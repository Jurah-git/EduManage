<?php
namespace App\Http\Controllers;

use App\Models\Annonce;
use App\Models\AnnonceParentLue;
use Illuminate\Http\Request;

class EspaceParentAnnonceController extends Controller
{
    /**
     * Récupérer le parent connecté dans son établissement.
     */
    private function parentConnecte(Request $request)
    {
        $user = $request->user();

        abort_if(
            ! $user || ! $user->ecole_id,
            403,
            'Aucun établissement associé à votre compte.'
        );

        $parent = $user->parentEleve()
            ->where('ecole_id', $user->ecole_id)
            ->first();

        abort_if(
            ! $parent,
            403,
            'Aucune fiche parent associée à votre compte.'
        );

        return $parent;
    }

    /**
     * Liste des annonces publiées accessibles aux parents.
     */
    public function index(Request $request)
    {
        $parent = $this->parentConnecte($request);

        $annonces = Annonce::query()
            ->where('ecole_id', $parent->ecole_id)
            ->where('statut', 'publie')
            ->whereIn('public_cible', ['tous', 'parents'])
            ->whereNotNull('date_publication')
            ->where('date_publication', '<=', now())
            ->orderByDesc('date_publication')
            ->paginate(10);

        return view('parent.annonces.index', compact('annonces'));
    }

    /**
     * Lire une annonce publiée.
     */
    public function show(Request $request, Annonce $annonce)
    {
        $parent = $this->parentConnecte($request);

        // Vérifier que l'annonce appartient à l'établissement du parent.
        abort_if(
            (int) $annonce->ecole_id !== (int) $parent->ecole_id,
            404
        );

        // Vérifier que l'annonce est effectivement accessible aux parents.
        abort_unless(
            $annonce->statut === 'publie'
            && in_array($annonce->public_cible, ['tous', 'parents'], true)
            && $annonce->date_publication !== null
            && $annonce->date_publication->lte(now()),
            404
        );

        // Enregistrer la lecture pour ce parent uniquement.
        AnnonceParentLue::updateOrCreate(
            [
                'annonce_id' => $annonce->id,
                'parent_id'  => $parent->id,
            ],
            [
                'read_at' => now(),
            ]
        );

        return view('parent.annonces.show', compact('annonce'));
    }
}