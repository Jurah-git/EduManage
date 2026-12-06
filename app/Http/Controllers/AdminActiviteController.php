<?php
namespace App\Http\Controllers;

use App\Models\EleveFrais;
use App\Models\InscriptionActivite;
use App\Models\TarifFrais;
use App\Models\TypeFrais;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AdminActiviteController extends Controller
{
        private function verifierPermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->aPermission($permission),
            403,
            'Vous n’avez pas la permission d’effectuer cette action.'
        );
    }
    /**
     * Afficher la liste des inscriptions.
     */
    public function inscriptions()
    {
        $this->verifierPermission('parascolaires.inscrire');
        $inscriptions = InscriptionActivite::with([
            'eleve.classe',
            'activite',
            'anneeScolaire',
        ])
            ->where('statut', '!=', 'annulee')
            ->latest()
            ->paginate(15);

        return view(
            'admin.activites.inscriptions',
            compact('inscriptions')
        );
    }

    /**
     * Modifier le statut d'une inscription.
     *
     * Lorsqu'une demande est acceptée, créer automatiquement
     * sa créance dans le module financier.
     */

    public function modifierStatut(
        Request $request,
        InscriptionActivite $inscription
    ) {
        $this->verifierPermission('parascolaires.inscrire');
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

        $nouveauStatut = $data['statut'];

        $inscription->load([
            'eleve',
            'activite',
            'anneeScolaire',
        ]);

        // Vérifications avant acceptation.
        if ($nouveauStatut === 'acceptee') {

            if (! $inscription->eleve) {
                return back()->with(
                    'error',
                    'Impossible d’accepter cette demande : élève introuvable.'
                );
            }

            if (! $inscription->activite) {
                return back()->with(
                    'error',
                    'Impossible d’accepter cette demande : activité introuvable.'
                );
            }

            if (! $inscription->anneeScolaire) {
                return back()->with(
                    'error',
                    'Impossible d’accepter cette demande : année scolaire introuvable.'
                );
            }

            if (! $inscription->eleve->classe_id) {
                return back()->with(
                    'error',
                    'Cet élève n’est associé à aucune classe. Impossible de créer sa créance.'
                );
            }
        }

        DB::transaction(function () use (
            $inscription,
            $nouveauStatut
        ) {

            // 1. Retrouver la créance éventuellement créée.
            $fraisActivite = EleveFrais::where(
                'inscription_activite_id',
                $inscription->id
            )
                ->lockForUpdate()
                ->first();

            // 2. Protection : empêcher le refus ou l'annulation
            // si un paiement valide existe déjà.
            if (
                in_array($nouveauStatut, ['refusee', 'annulee'])
                && $fraisActivite
            ) {
                $montantPaye = (float) $fraisActivite
                    ->detailsPaiements()
                    ->whereHas('paiement', function ($query) {
                        $query->where('statut', 'valide');
                    })
                    ->sum('montant_paye');

                if ($montantPaye > 0) {
                    throw ValidationException::withMessages([
                        'statut' => 'Cette créance a déjà reçu un paiement. Annulez d’abord le paiement dans le module financier avant de refuser ou annuler cette demande.',
                    ]);
                }
            }

            // 3. Modifier le statut de la demande.
            $inscription->update([
                'statut'                  => $nouveauStatut,
                'notification_parent_vue' => in_array(
                    $nouveauStatut,
                    ['acceptee', 'refusee', 'annulee']
                ) ? false : true,
            ]);

            // 4. Refus ou annulation :
            // annuler également la créance financière.
            if (in_array($nouveauStatut, ['refusee', 'annulee'])) {

                if ($fraisActivite) {
                    $fraisActivite->update([
                        'statut' => 'annule',
                    ]);
                }

                return;
            }

            // Aucun traitement financier supplémentaire
            // si la demande est simplement en attente.
            if ($nouveauStatut !== 'acceptee') {
                return;
            }

            $eleve         = $inscription->eleve;
            $activite      = $inscription->activite;
            $anneeScolaire = $inscription->anneeScolaire;

            $montant = (float) $inscription->tarif_applique;

            // Une activité gratuite ne génère aucune créance.
            if (
                $activite->periodicite === 'Gratuit'
                || $montant <= 0
            ) {
                return;
            }

            // 5. Retrouver ou créer le type de frais.
            $typeFrais = TypeFrais::firstOrCreate(
                [
                    'activite_parascolaire_id' => $activite->id,
                ],
                [
                    'nom'         => 'Activité parascolaire - ' . $activite->nom,
                    'description' => 'Frais liés à l’activité parascolaire.',
                    'frequence'   => 'unique',
                    'actif'       => true,
                ]
            );

            // 6. Retrouver ou créer le tarif financier.
            $tarifFrais = TarifFrais::firstOrCreate(
                [
                    'type_frais_id'     => $typeFrais->id,
                    'annee_scolaire_id' => $anneeScolaire->id,
                    'classe_id'         => $eleve->classe_id,
                ],
                [
                    'montant'    => $montant,
                    'date_debut' => now()->toDateString(),
                    'date_fin'   => null,
                    'actif'      => true,
                ]
            );

            // 7. Créer la créance uniquement si elle n'existe pas.
            $fraisActivite = EleveFrais::firstOrCreate(
                [
                    'inscription_activite_id' => $inscription->id,
                ],
                [
                    'eleve_id'       => $eleve->id,
                    'tarif_frais_id' => $tarifFrais->id,
                    'libelle'        => 'Activité parascolaire : ' . $activite->nom,
                    'cle_periode'    => 'ACT-' . $inscription->id,
                    'montant_du'     => $montant,
                    'mois'           => null,
                    'annee'          => now()->year,
                    'date_echeance'  => null,
                    'statut'         => 'impaye',
                ]
            );

            // 8. Réactiver une ancienne créance annulée.
            if ($fraisActivite->statut === 'annule') {
                $fraisActivite->update([
                    'statut' => 'impaye',
                ]);
            }
        });

        return redirect()
            ->route('admin.activites.inscriptions')
            ->with(
                'success',
                $nouveauStatut === 'acceptee'
                    ? 'La demande a été acceptée. La créance a été intégrée au module financier si l’activité est payante.'
                    : 'Le statut de l’inscription a été modifié avec succès.'
            );
    }

    /**
     * Marquer une notification d'inscription comme vue
     * et afficher directement les détails de la demande.
     */
    public function voirNotification(InscriptionActivite $inscription)
    {
        $this->verifierPermission('parascolaires.inscrire');
        // Marquer la notification comme vue.
        $inscription->notification_vue = true;
        $inscription->save();

        // Charger les informations de l'élève et de sa demande.
        $inscription->load([
            'eleve.classe',
            'activite',
            'anneeScolaire',
        ]);

        $statuts = [
            'acceptee'   => [
                'label' => 'Acceptée',
                'class' => 'ins-status-accepted',
            ],
            'en_attente' => [
                'label' => 'En attente',
                'class' => 'ins-status-pending',
            ],
            'refusee'    => [
                'label' => 'Refusée',
                'class' => 'ins-status-refused',
            ],
            'annulee'    => [
                'label' => 'Annulée',
                'class' => 'ins-status-cancelled',
            ],
        ];

        return view(
            'admin.activites.inscription-details',
            compact('inscription', 'statuts')
        );
    }
}