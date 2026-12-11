<?php
namespace App\Http\Controllers;

use App\Models\CreneauEmploiTemps;
use App\Models\EmploiTemps;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class CreneauEmploiTempsController extends Controller
{
    /**
     * Récupérer l'établissement connecté.
     */
    private function ecoleId(): int
    {
        $ecoleId = auth()->user()?->ecole_id;

        abort_if(! $ecoleId, 403, 'Aucun établissement associé à ce compte.');

        return (int) $ecoleId;
    }

    /**
     * Vérifier l'appartenance de l'emploi du temps à l'établissement.
     */
    private function verifierEmploiTemps(EmploiTemps $emploiTemps): void
    {
        $ecoleId = $this->ecoleId();

        abort_unless(
            (int) $emploiTemps->ecole_id === $ecoleId,
            404
        );

        abort_unless(
            DB::table('classes')
                ->where('id', $emploiTemps->classe_id)
                ->where('ecole_id', $ecoleId)
                ->exists(),
            404
        );

        abort_unless(
            DB::table('annee_scolaires')
                ->where('id', $emploiTemps->annee_scolaire_id)
                ->where('ecole_id', $ecoleId)
                ->exists(),
            404
        );
    }

    /**
     * Ajouter un créneau horaire.
     */
    public function store(Request $request, EmploiTemps $emploiTemps)
    {
        $ecoleId = $this->ecoleId();

        $this->verifierEmploiTemps($emploiTemps);

        if ($emploiTemps->statut === 'publie') {
            return back()->with(
                'error',
                "Impossible de modifier un emploi du temps publié."
            );
        }

        $validated = $request->validate([
            'matiere_id'    => [
                'required',
                'integer',
                Rule::exists('matieres', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'enseignant_id' => [
                'required',
                'integer',
                Rule::exists('enseignants', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'salle_id'      => [
                'required',
                'integer',
                Rule::exists('salles', 'id')
                    ->where('ecole_id', $ecoleId),
            ],
            'jour'          => [
                'required',
                'in:Lundi,Mardi,Mercredi,Jeudi,Vendredi,Samedi',
            ],
            'heure_debut'   => [
                'required',
                'date_format:H:i',
            ],
            'heure_fin'     => [
                'required',
                'date_format:H:i',
                'after:heure_debut',
            ],
        ], [
            'matiere_id.required'     => 'Veuillez sélectionner une matière.',
            'matiere_id.exists'       => 'La matière sélectionnée est introuvable dans votre établissement.',
            'enseignant_id.required'  => 'Veuillez sélectionner un enseignant.',
            'enseignant_id.exists'    => "L'enseignant sélectionné est introuvable dans votre établissement.",
            'salle_id.required'       => 'Veuillez sélectionner une salle.',
            'salle_id.exists'         => 'La salle sélectionnée est introuvable dans votre établissement.',
            'jour.required'           => 'Veuillez sélectionner un jour.',
            'jour.in'                 => 'Le jour sélectionné est invalide.',
            'heure_debut.required'    => "Veuillez renseigner l'heure de début.",
            'heure_debut.date_format' => "Le format de l'heure de début est invalide.",
            'heure_fin.required'      => "Veuillez renseigner l'heure de fin.",
            'heure_fin.date_format'   => "Le format de l'heure de fin est invalide.",
            'heure_fin.after'         => "L'heure de fin doit être postérieure à l'heure de début.",
        ]);

        /*
        |--------------------------------------------------------------------------
        | VÉRIFIER L'ASSOCIATION MATIÈRE / CLASSE
        |--------------------------------------------------------------------------
        */

        $matiereAutorisee = DB::table('classe_matiere')
            ->where('classe_id', $emploiTemps->classe_id)
            ->where('matiere_id', $validated['matiere_id'])
            ->whereExists(function ($query) use ($ecoleId) {
                $query->selectRaw('1')
                    ->from('classes')
                    ->whereColumn('classes.id', 'classe_matiere.classe_id')
                    ->where('classes.ecole_id', $ecoleId);
            })
            ->whereExists(function ($query) use ($ecoleId) {
                $query->selectRaw('1')
                    ->from('matieres')
                    ->whereColumn('matieres.id', 'classe_matiere.matiere_id')
                    ->where('matieres.ecole_id', $ecoleId);
            })
            ->exists();

        if (! $matiereAutorisee) {
            return back()
                ->withInput()
                ->withErrors([
                    'matiere_id' =>
                    "Cette matière n'est pas associée à la classe sélectionnée.",
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | DÉTECTION DES CONFLITS HORAIRES
        |--------------------------------------------------------------------------
        */

        $chevauchement = CreneauEmploiTemps::query()
            ->where('ecole_id', $ecoleId)
            ->where('jour', $validated['jour'])
            ->where('heure_debut', '<', $validated['heure_fin'])
            ->where('heure_fin', '>', $validated['heure_debut'])
            ->whereHas('emploiTemps', function ($query) use (
                $emploiTemps,
                $ecoleId
            ) {
                $query->where('ecole_id', $ecoleId)
                    ->where(
                        'annee_scolaire_id',
                        $emploiTemps->annee_scolaire_id
                    );
            })
            ->where(function ($query) use ($emploiTemps, $validated) {
                $query->whereHas(
                    'emploiTemps',
                    function ($sousQuery) use ($emploiTemps) {
                        $sousQuery->where(
                            'classe_id',
                            $emploiTemps->classe_id
                        );
                    }
                )
                    ->orWhere('enseignant_id', $validated['enseignant_id'])
                    ->orWhere('salle_id', $validated['salle_id']);
            })
            ->exists();

        if ($chevauchement) {
            return back()
                ->withInput()
                ->withErrors([
                    'heure_debut' =>
                    "Conflit horaire : cette classe, cet enseignant ou cette salle est déjà occupé sur ce créneau.",
                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | ENREGISTRER LE CRÉNEAU
        |--------------------------------------------------------------------------
        */

        $emploiTemps->creneaux()->create([
             ...$validated,
            'ecole_id' => $ecoleId,
        ]);

        return redirect()
            ->route('emplois-temps.show', $emploiTemps)
            ->with('success', 'Le créneau horaire a été ajouté avec succès.');
    }

    /**
     * Supprimer un créneau horaire.
     */
    public function destroy(
        EmploiTemps $emploiTemps,
        CreneauEmploiTemps $creneau
    ) {
        $this->verifierEmploiTemps($emploiTemps);

        if ($emploiTemps->statut === 'publie') {
            return back()->with(
                'error',
                "Impossible de modifier un emploi du temps publié."
            );
        }

        abort_unless(
            (int) $creneau->emploi_temps_id === (int) $emploiTemps->id
            && (int) $creneau->ecole_id === $this->ecoleId(),
            404
        );

        $creneau->delete();

        return redirect()
            ->route('emplois-temps.show', $emploiTemps)
            ->with('success', 'Le créneau horaire a été supprimé avec succès.');
    }
}