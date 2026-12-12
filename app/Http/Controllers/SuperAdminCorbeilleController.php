<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Ecole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SuperAdminCorbeilleController extends Controller
{
    private function verifierAcces(Request $request): void
    {
        abort_unless(
            $request->user()
            && $request->user()->hasRole('Super Administrateur SaaS'),
            403
        );
    }

    private function administrateurs()
    {
        return User::query()
            ->whereNotNull('users.ecole_id')
            ->whereExists(function ($query) {
                $query->selectRaw('1')
                    ->from('model_has_roles as mhr')
                    ->join('roles as r', 'r.id', '=', 'mhr.role_id')
                    ->whereColumn('mhr.model_id', 'users.id')
                    ->whereColumn('mhr.team_id', 'users.ecole_id')
                    ->whereColumn('r.team_id', 'users.ecole_id')
                    ->where('mhr.model_type', User::class)
                    ->where('r.name', 'Administrateur')
                    ->where('r.guard_name', 'web');
            });
    }

    public function index(Request $request)
    {
        $this->verifierAcces($request);

        $search = trim((string) $request->input('search', ''));

        $totalComptes = $this->administrateurs()
            ->onlyTrashed()->count();

        $totalEcoles = Ecole::onlyTrashed()->count();

        $comptes = $this->administrateurs()
            ->onlyTrashed()
            ->with(['ecole' => function ($query) {
                $query->withTrashed();
            }])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('deleted_at')
            ->paginate(10, ['*'], 'comptes_page')
            ->withQueryString();

        $ecoles = Ecole::onlyTrashed()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nom', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('deleted_at')
            ->paginate(10, ['*'], 'ecoles_page')
            ->withQueryString();

        return view('super-admin.corbeille.index', compact(
            'comptes',
            'ecoles',
            'totalComptes',
            'totalEcoles',
            'search'
        ));
    }

    public function restaurerCompte(Request $request, $id)
    {
        $this->verifierAcces($request);

        $request->validate([
            'restaurer_ecole' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($request, $id) {

            $compte = $this->administrateurs()
                ->onlyTrashed()
                ->findOrFail($id);

            $ecole = Ecole::withTrashed()
                ->lockForUpdate()
                ->findOrFail($compte->ecole_id);

            $compte = $this->administrateurs()
                ->onlyTrashed()
                ->lockForUpdate()
                ->findOrFail($id);

            abort_unless(
                (int) $compte->ecole_id === (int) $ecole->id,
                409
            );

            if ($this->administrateurs()
                ->where('users.ecole_id', $ecole->id)
                ->exists()) {

                throw \Illuminate\Validation\ValidationException::withMessages([
                    'restauration' => "Cet établissement possède déjà un administrateur non supprimé.",
                ]);
            }

            if ($ecole->trashed()) {
                if (! $request->boolean('restaurer_ecole')) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'restauration' => "Veuillez également restaurer l'établissement associé.",
                    ]);
                }

                if (! $ecole->restore()) {
                    throw new \RuntimeException("Échec de la restauration de l'établissement.");
                }
            }

            if (! $compte->restore()) {
                throw new \RuntimeException("Échec de la restauration du compte.");
            }
        });

        Log::info('Restauration compte administrateur SaaS', [
            'super_admin_id' => $request->user()->id,
            'compte_id' => $id,
        ]);

        return redirect()
            ->route('super-admin.corbeille.index')
            ->with('success', 'Le compte administrateur a été restauré avec succès.');
    }

    public function restaurerEcole(Request $request, $id)
    {
        $this->verifierAcces($request);

        DB::transaction(function () use ($id) {
            $ecole = Ecole::onlyTrashed()
                ->lockForUpdate()
                ->findOrFail($id);

            if (! $ecole->restore()) {
                throw new \RuntimeException("Échec de la restauration.");
            }
        });

        Log::info('Restauration établissement SaaS', [
            'super_admin_id' => $request->user()->id,
            'ecole_id' => $id,
        ]);

        return redirect()
            ->route('super-admin.corbeille.index')
            ->with('success', "L'établissement a été restauré avec succès.");
    }
}