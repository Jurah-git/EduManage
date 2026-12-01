<?php

namespace App\Http\Controllers;

use App\Models\CategorieLivre;
use App\Models\Eleve;
use App\Models\Emprunt;
use App\Models\Livre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BibliothequeController extends Controller
{
    public function index()
    {
        $totalLivres = Livre::count();
        $totalExemplaires = Livre::sum('quantite_totale');
        $exemplairesDisponibles = Livre::sum('quantite_disponible');
        $empruntsEnCours = Emprunt::where('statut', 'en_cours')->count();
        $empruntsEnRetard = Emprunt::where('statut', 'en_cours')
            ->whereDate('date_retour_prevue', '<', today())
            ->count();

        $derniersEmprunts = Emprunt::with(['livre', 'eleve'])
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

    public function emprunt()
    {
        $emprunts = Emprunt::with(['livre', 'eleve'])
            ->latest()
            ->paginate(15);

        $livres = Livre::where('actif', true)
            ->where('quantite_disponible', '>', 0)
            ->orderBy('titre')
            ->get();

        $eleves = Eleve::orderBy('nom')
            ->orderBy('prenom')
            ->get();

        return view('biblio.emprunt', compact(
            'emprunts',
            'livres',
            'eleves'
        ));
    }

    public function storeEmprunt(Request $request)
    {
        $data = $request->validate([
            'livre_id' => ['required', 'exists:livres,id'],
            'eleve_id' => ['required', 'exists:eleves,id'],
            'date_emprunt' => ['required', 'date'],
            'date_retour_prevue' => ['required', 'date', 'after_or_equal:date_emprunt'],
            'observations' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($data, $request) {
            $livre = Livre::whereKey($data['livre_id'])
                ->lockForUpdate()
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
                'livre_id' => $livre->id,
                'eleve_id' => $data['eleve_id'],
                'user_id' => $request->user()->id,
                'date_emprunt' => $data['date_emprunt'],
                'date_retour_prevue' => $data['date_retour_prevue'],
                'statut' => 'en_cours',
                'observations' => $data['observations'] ?? null,
            ]);
        });

        return redirect()->route('biblio.emprunt')
            ->with('success', 'Emprunt enregistré et stock actualisé.');
    }

    public function retour(Emprunt $emprunt)
    {
        DB::transaction(function () use ($emprunt) {
            $empruntVerrouille = Emprunt::whereKey($emprunt->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($empruntVerrouille->statut !== 'en_cours') {
                throw ValidationException::withMessages([
                    'emprunt' => 'Cet emprunt a déjà été retourné.',
                ]);
            }

            $livre = Livre::whereKey($empruntVerrouille->livre_id)
                ->lockForUpdate()
                ->firstOrFail();

            $empruntVerrouille->update([
                'statut' => 'retourne',
                'date_retour' => today(),
            ]);

            $livre->increment('quantite_disponible');
        });

        return redirect()->route('biblio.emprunt')
            ->with('success', 'Retour enregistré et stock actualisé.');
    }
}