<?php
namespace App\Http\Controllers;

use App\Models\Eleve;
use App\Models\Emprunt;
use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class BibliothequeController extends Controller
{
    /**
     * Récupérer l'établissement de l'utilisateur connecté.
     */
    private function ecoleId(): int
    {
        $ecoleId = auth()->user()?->ecole_id;

        abort_unless($ecoleId, 403, 'Aucun établissement associé à votre compte.');

        return (int) $ecoleId;
    }

    /**
     * Vérifier les permissions.
     */
    private function verifierPermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->aPermission('bibliotheque.' . $permission),
            403,
            'Vous n’avez pas l’autorisation.'
        );
    }

    /**
     * Vérifier qu'un emprunt appartient à l'établissement connecté.
     */
    private function verifierEmprunt(Emprunt $emprunt): void
    {
        abort_unless(
            (int) $emprunt->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Tableau de bord de la bibliothèque.
     */
    public function index()
    {
        $this->verifierPermission('voir');

        $ecoleId = $this->ecoleId();

        $totalLivres = Livre::where('ecole_id', $ecoleId)
            ->count();

        $totalExemplaires = Livre::where('ecole_id', $ecoleId)
            ->sum('quantite_totale');

        $exemplairesDisponibles = Livre::where('ecole_id', $ecoleId)
            ->sum('quantite_disponible');

        $empruntsEnCours = Emprunt::where('ecole_id', $ecoleId)
            ->where('statut', 'en_cours')
            ->count();

        $empruntsEnRetard = Emprunt::where('ecole_id', $ecoleId)
            ->where('statut', 'en_cours')
            ->whereDate('date_retour_prevue', '<', today())
            ->count();

        $derniersEmprunts = Emprunt::where('ecole_id', $ecoleId)
            ->with([
                'livre' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
                'eleve' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->latest()
            ->take(8)
            ->get();

        return view('biblio.index', compact(
            'totalLivres',
            'totalExemplaires',
            'exemplairesDisponibles',
            'empruntsEnCours',
            'empruntsEnRetard',
            'derniersEmprunts'
        ));
    }

    /**
     * Liste des emprunts et données disponibles.
     */
    public function emprunt()
    {
        $this->verifierPermission('voir');

        $ecoleId = $this->ecoleId();

        $emprunts = Emprunt::where('ecole_id', $ecoleId)
            ->with([
                'livre' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
                'eleve' => function ($query) use ($ecoleId) {
                    $query->where('ecole_id', $ecoleId);
                },
            ])
            ->latest()
            ->paginate(15);

        $livres = Livre::where('ecole_id', $ecoleId)
            ->where('actif', true)
            ->where('quantite_disponible', '>', 0)
            ->orderBy('titre')
            ->get();

        $eleves = Eleve::where('ecole_id', $ecoleId)
            ->orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('biblio.emprunt', compact(
            'emprunts',
            'livres',
            'eleves'
        ));
    }

    /**
     * Enregistrer un emprunt.
     */
    public function storeEmprunt(Request $request)
    {
        $this->verifierPermission('valider');

        $ecoleId = $this->ecoleId();

        $data = $request->validate([
            'livre_id'           => [
                'required',
                Rule::exists('livres', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'eleve_id'           => [
                'required',
                Rule::exists('eleves', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'date_emprunt'       => [
                'required',
                'date',
            ],
            'date_retour_prevue' => [
                'required',
                'date',
                'after_or_equal:date_emprunt',
            ],
            'observations'       => [
                'nullable',
                'string',
            ],
        ]);

        DB::transaction(function () use ($data, $request, $ecoleId) {
            $livre = Livre::where('ecole_id', $ecoleId)
                ->whereKey($data['livre_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $eleve = Eleve::where('ecole_id', $ecoleId)
                ->whereKey($data['eleve_id'])
                ->firstOrFail();

            if (! $livre->actif) {
                throw ValidationException::withMessages([
                    'livre_id' => 'Ce livre est désactivé.',
                ]);
            }

            if ($livre->quantite_disponible < 1) {
                throw ValidationException::withMessages([
                    'livre_id' => 'Aucun exemplaire disponible pour ce livre.',
                ]);
            }

            $livre->decrement('quantite_disponible');

            Emprunt::create([
                'ecole_id'           => $ecoleId,
                'livre_id'           => $livre->id,
                'eleve_id'           => $eleve->id,
                'user_id'            => $request->user()->id,
                'date_emprunt'       => $data['date_emprunt'],
                'date_retour_prevue' => $data['date_retour_prevue'],
                'statut'             => 'en_cours',
                'observations'       => $data['observations'] ?? null,
            ]);
        });

        return redirect()->route('biblio.emprunt')
            ->with('success', 'Emprunt enregistré et stock actualisé.');
    }

    /**
     * Enregistrer le retour d'un livre.
     */
    public function retour(Emprunt $emprunt)
    {
        $this->verifierPermission('valider');

        $ecoleId = $this->ecoleId();

        // Vérification avant toute opération.
        $this->verifierEmprunt($emprunt);

        DB::transaction(function () use ($emprunt, $ecoleId) {
            $empruntVerrouille = Emprunt::where('ecole_id', $ecoleId)
                ->whereKey($emprunt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($empruntVerrouille->statut !== 'en_cours') {
                throw ValidationException::withMessages([
                    'emprunt' => 'Cet emprunt a déjà été retourné.',
                ]);
            }

            $livre = Livre::where('ecole_id', $ecoleId)
                ->whereKey($empruntVerrouille->livre_id)
                ->lockForUpdate()
                ->firstOrFail();

            $empruntVerrouille->update([
                'statut'      => 'retourne',
                'date_retour' => today(),
            ]);

            $livre->increment('quantite_disponible');
        });

        return redirect()->route('biblio.emprunt')
            ->with('success', 'Retour enregistré et stock actualisé.');
    }
}