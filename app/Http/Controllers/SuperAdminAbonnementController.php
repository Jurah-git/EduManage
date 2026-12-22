<?php

namespace App\Http\Controllers;

use App\Models\Ecole;
use App\Models\AbonnementSaas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class SuperAdminAbonnementController extends Controller
{
    private function verifierAcces(Request $request): void
    {
        abort_unless(
            $request->user()
            && $request->user()->hasRole('Super Administrateur SaaS'),
            403
        );
    }

    public function index(Request $request)
    {
        $this->verifierAcces($request);

        $search = trim((string) $request->input('search', ''));
        $statut = $request->input('statut', '');

        $today = today()->toDateString();
        $limite = today()->addDays(30)->toDateString();

        $totalEcoles = Ecole::clients()->count();

        $totalActifs = Ecole::clients()->where('statut', 'active')
            ->whereDate('date_expiration', '>', $limite)
            ->count();

        $totalExpirations = Ecole::clients()->where('statut', 'active')
            ->whereDate('date_expiration', '>=', $today)
            ->whereDate('date_expiration', '<=', $limite)
            ->count();

        $totalExpires = Ecole::clients()->where('statut', 'active')
            ->whereDate('date_expiration', '<', $today)
            ->count();

        $totalSuspendus = Ecole::clients()->where('statut', '!=', 'active')
            ->count();

        $totalSansExpiration = Ecole::clients()->where('statut', 'active')
            ->whereNull('date_expiration')
            ->count();

        $query = Ecole::clients()->withCount('abonnements');

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('nom', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%");
            });
        }

        switch ($statut) {

            case 'actif':
                $query->where('statut', 'active')
                    ->whereDate('date_expiration', '>', $limite);
                break;

            case 'bientot_expire':
                $query->where('statut', 'active')
                    ->whereDate('date_expiration', '>=', $today)
                    ->whereDate('date_expiration', '<=', $limite);
                break;

            case 'expire':
                $query->where('statut', 'active')
                    ->whereDate('date_expiration', '<', $today);
                break;

            case 'suspendu':
                $query->where('statut', '!=', 'active');
                break;

            case 'sans_expiration':
                $query->where('statut', 'active')
                    ->whereNull('date_expiration');
                break;
        }

        $ecoles = $query->orderBy('nom')
            ->paginate(10)
            ->withQueryString();

        $historique = AbonnementSaas::with(['ecole', 'superAdmin'])
            ->whereHas('ecole')
            ->latest()
            ->take(10)
            ->get();

        return view('super-admin.abonnements.index', compact(
            'ecoles',
            'search',
            'statut',
            'totalEcoles',
            'totalActifs',
            'totalExpirations',
            'totalExpires',
            'totalSuspendus',
            'totalSansExpiration',
            'historique'
        ));
    }

    public function renouveler(Request $request, $id)
    {
        $this->verifierAcces($request);

        $data = $request->validate([
            'confirmation' => ['required', 'accepted'],
            'duree_mois' => ['required', 'integer', 'min:1', 'max:12'],
            'expiration_attendue' => ['nullable', 'date_format:Y-m-d'],
            'montant' => ['nullable', 'numeric', 'min:0', 'max:9999999999999'],
            'mode_paiement' => ['nullable', 'string', 'max:100'],
            'reference_paiement' => ['nullable', 'string', 'max:255'],
            'observation' => ['nullable', 'string', 'max:2000'],
        ]);

        $nouvelleExpiration = DB::transaction(function () use (
            $request, $id, $data
        ) {

            $ecole = Ecole::clients()->lockForUpdate()->findOrFail($id);

            $ancienneExpiration = $ecole->date_expiration
                ?->format('Y-m-d');

            if ($ancienneExpiration !== ($data['expiration_attendue'] ?? null)) {
                throw ValidationException::withMessages([
                    'renouvellement' => 'La date a deja change. Rechargez la page avant de continuer.',
                ]);
            }

            $nouvelleExpiration = $ecole->prochaineExpiration((int) $data['duree_mois']);

            AbonnementSaas::create([
                'ecole_id' => $ecole->id,
                'super_admin_id' => $request->user()->id,
                'ancienne_expiration' => $ancienneExpiration,
                'nouvelle_expiration' => $nouvelleExpiration,
                'duree_mois' => (int) $data['duree_mois'],
                'montant' => $data['montant'] ?? null,
                'mode_paiement' => $data['mode_paiement'] ?? null,
                'reference_paiement' => $data['reference_paiement'] ?? null,
                'observation' => $data['observation'] ?? null,
            ]);

            $ecole->update([
                'date_expiration' => $nouvelleExpiration,
            ]);

            return $nouvelleExpiration;
        });

        Log::info('Renouvellement abonnement SaaS', [
            'ecole_id' => $id,
            'super_admin_id' => $request->user()->id,
            'nouvelle_expiration' => $nouvelleExpiration->format('Y-m-d'),
        ]);

        return redirect()
            ->route('super-admin.abonnements.index')
            ->with(
                'success',
                'Abonnement renouvele pour ' . $data['duree_mois'] . ' mois. Nouvelle expiration : '
                . $nouvelleExpiration->format('d/m/Y')
            );
    }

    public function historique(Request $request, $id)
    {
        $this->verifierAcces($request);

        $etablissementHistorique = Ecole::findOrFail($id);

        $abonnements = $etablissementHistorique->abonnements()
            ->with('superAdmin')
            ->latest()
            ->paginate(15);

        return view(
            'super-admin.abonnements.historique',
            compact('etablissementHistorique', 'abonnements')
        );
    }
}