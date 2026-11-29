<?php
namespace App\Http\Controllers;

use App\Models\InscriptionActivite;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminActiviteController extends Controller
{
    /**
     * Afficher la liste des inscriptions.
     */
    public function inscriptions()
    {
        $inscriptions = InscriptionActivite::with([
            'eleve.classe',
            'activite',
            'anneeScolaire',
        ])
            ->latest()
            ->paginate(15);

        return view(
            'admin.activites.inscriptions',
            compact('inscriptions')
        );
    }

    /**
     * Modifier le statut d'une inscription.
     */
    public function modifierStatut(Request $request, InscriptionActivite $inscription)
    {
        $data = $request->validate([
            'statut' => [
                'required',
                'string',
                Rule::in([
                    'en_attente',
                    'acceptee',
                    'refusee',
                    'annulee',
                ]),
            ],
        ]);

        $inscription->update([
            'statut' => $data['statut'],
        ]);

        return redirect()
            ->route('admin.activites.inscriptions')
            ->with('success', 'Le statut de l’inscription a été modifié avec succès.');
    }
}