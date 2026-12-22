<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Services\DemoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class SuperAdminDemoController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate([
            'search' => ['nullable', 'string', 'max:160'],
            'status' => ['nullable', Rule::in(['active','expired','suspended','converted','archived'])],
        ]);
        $query = Ecole::withTrashed()->whereNotNull('demo_started_at');
        if (!empty($data['search'])) {
            $search = $data['search'];
            $query->where(fn ($q) => $q->where('nom', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }
        $status = $data['status'] ?? '';
        if ($status === 'archived') {
            $query->whereNotNull('deleted_at');
        } elseif ($status !== '') {
            $query->whereNull('deleted_at');
            match ($status) {
                'converted' => $query->whereNotNull('demo_converted_at'),
                'active' => $query->whereNull('demo_converted_at')->where('statut','active')->where('demo_expires_at','>',now()),
                'expired' => $query->whereNull('demo_converted_at')->where('statut','active')
                    ->where(fn ($q) => $q->whereNull('demo_expires_at')->orWhere('demo_expires_at','<=',now())),
                'suspended' => $query->whereNull('demo_converted_at')->where('statut','!=','active'),
            };
        }
        $demos = $query->latest('demo_started_at')->withCount('users')->paginate(12)->withQueryString();
        $settings = DemoService::settings();
        $total = Ecole::withTrashed()->whereNotNull('demo_started_at')->count();
        $active = DemoService::activeCount();
        $unread = DemoService::unreadCount();
        $pending = DB::table('demo_requests')->whereNull('activated_at')->where('expires_at','>',now())->count();
        return view('super-admin.demo.index', compact('demos','settings','total','active','unread','pending','status'));
    }

    public function settings(Request $request)
    {
        $data = $request->validate([
            'enabled' => ['required','boolean'],
            'hours' => ['required','integer','min:24','max:168'],
            'max_active' => ['required','integer','min:1','max:20'],
            'daily_limit' => ['required','integer','min:1','max:50'],
        ]);
        DB::transaction(function () use ($data) {
            DemoService::settings(true);
            DB::table('demo_settings')->where('id',1)->update($data);
        });
        return back()->with('success','Paramètres des futurs essais enregistrés.');
    }

    public function read()
    {
        Ecole::whereNotNull('demo_started_at')->whereNull('demo_seen_at')->update(['demo_seen_at' => now()]);
        return back()->with('success','Notifications marquées comme lues.');
    }

    public function update(Request $request, int $id)
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(['extend','suspend','resume','convert'])],
            'hours' => ['required_if:action,extend','nullable','integer','min:1','max:168'],
            'date_expiration' => ['required_if:action,convert','nullable','date_format:Y-m-d','after_or_equal:today'],
            'confirmation' => ['exclude_unless:action,convert','required','accepted'],
        ]);
        DB::transaction(function () use ($data, $id) {
            $settings = DemoService::settings(true);
            $school = Ecole::whereNotNull('demo_started_at')->whereNull('demo_converted_at')
                ->lockForUpdate()->findOrFail($id);
            switch ($data['action']) {
                case 'extend':
                    $base = $school->demo_expires_at && $school->demo_expires_at->isFuture()
                        ? $school->demo_expires_at->copy() : now();
                    $end = $base->addHours((int) $data['hours']);
                    if ($end->gt(now()->addDays(14))) {
                        throw \Illuminate\Validation\ValidationException::withMessages(['hours'=>'Échéance maximale : 14 jours à compter de maintenant.']);
                    }
                    if (($school->statut !== 'active' || $school->abonnementExpire()) &&
                        DemoService::activeCount() >= $settings->max_active) {
                        throw \Illuminate\Validation\ValidationException::withMessages(['hours'=>'Limite des essais actifs atteinte.']);
                    }
                    $school->forceFill(['demo_expires_at'=>$end,'statut'=>'active'])->save();
                    break;
                case 'suspend':
                    $school->update(['statut'=>'suspendue']);
                    break;
                case 'resume':
                    abort_if($school->abonnementExpire(), 422, 'Prolongez cet essai expiré.');
                    abort_if($school->statut !== 'active' && DemoService::activeCount() >= $settings->max_active, 422, 'Limite atteinte.');
                    $school->update(['statut'=>'active']);
                    break;
                case 'convert':
                    $school->forceFill(['demo_converted_at'=>now(), 'statut'=>'active',
                        'date_expiration'=>$data['date_expiration']])->save();
                    break;
            }
        }, 3);
        Log::info('Gestion compte démo', ['school_id'=>$id, 'action'=>$data['action'], 'super_admin_id'=>$request->user()->id]);
        return back()->with('success','Compte démo mis à jour.');
    }
}
