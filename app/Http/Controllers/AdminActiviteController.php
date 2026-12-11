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
    /**
     * Récupérer l'établissement de l'utilisateur connecté.
     */
    private function ecoleId(): int
    {
        $ecoleId = auth()->user()?->ecole_id;

        abort_unless(
            $ecoleId,
            403,
            "Aucun établissement n'est associé à votre compte."
        );

        return (int) $ecoleId;
    }

    /**
     * Vérifier les permissions.
     */
    private function verifierPermission(string $permission): void
    {
        abort_unless(
            auth()->user()?->aPermission($permission),
            403,
            'Vous n’avez pas la permission d’effectuer cette action.'
        );
    }

    /**
     * Vérifier qu'une inscription appartient à l'établissement connecté.
     */
    private function verifierInscription(
        InscriptionActivite $inscription
    ): void {
        abort_unless(
            (int) $inscription->ecole_id === $this->ecoleId(),
            404
        );
    }

    /**
     * Vérifier que les relations appartiennent au même établissement.
     */
    private function verifierRelationsInscription(
        InscriptionActivite $inscription,
        int $ecoleId
    ): void {
        $inscription->loadMissing([
            'eleve',
            'activite',
            'anneeScolaire',
        ]);

        abort_unless(
            $inscription->eleve
            && (int) $inscription->eleve->ecole_id === $ecoleId,
            404
        );

        abort_unless(
            $inscription->activite
            && (int) $inscription->activite->ecole_id === $ecoleId,
            404
        );

        abort_unless(
            $inscription->anneeScolaire
            && (int) $inscription->anneeScolaire->ecole_id === $ecoleId,
            404
        );
    }

    /**
     * Afficher la liste des inscriptions de l'établissement.
     */
    public function inscriptions()
    {
        $this->verifierPermission('parascolaires.inscrire');

        $ecoleId = $this->ecoleId();

        $inscriptions = InscriptionActivite::with([
            'eleve.classe',
            'activite',
            'anneeScolaire',
        ])
            ->where('ecole_id', $ecoleId)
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

        $ecoleId = $this->ecoleId();

        $this->verifierInscription($inscription);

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

        // Vérifier les relations avant toute opération financière.
        if ($nouveauStatut === 'acceptee') {
            $this->verifierRelationsInscription(
                $inscription,
                $ecoleId
            );

            if (! $inscription->eleve->classe_id) {
                return back()->with(
                    'error',
                    'Cet élève n’est associé à aucune classe. Impossible de créer sa créance.'
                );
            }

            // La classe doit appartenir au même établissement.
            $classeExiste = DB::table('classes')
                ->where('id', $inscription->eleve->classe_id)
                ->where('ecole_id', $ecoleId)
                ->exists();

            if (! $classeExiste) {
                return back()->with(
                    'error',
                    'La classe de cet élève ne correspond pas à votre établissement.'
                );
            }
        }

        DB::transaction(function () use (
            $inscription,
            $nouveauStatut,
            $ecoleId
        ) {
            // Verrouiller l'inscription et vérifier son établissement.
            $inscription = InscriptionActivite::where('id', $inscription->id)
                ->where('ecole_id', $ecoleId)
                ->lockForUpdate()
                ->firstOrFail();

            $inscription->load([
                'eleve',
                'activite',
                'anneeScolaire',
            ]);

            // Retrouver uniquement la créance de cet établissement.
            $fraisActivite = EleveFrais::where(
                'inscription_activite_id',
                $inscription->id
            )
                ->where('ecole_id', $ecoleId)
                ->lockForUpdate()
                ->first();

            // Empêcher le refus ou l'annulation si un paiement valide existe.
            if (
                in_array($nouveauStatut, ['refusee', 'annulee'])
                && $fraisActivite
            ) {
                $montantPaye = $fraisActivite
                    ->detailsPaiements()
                    ->whereHas('paiement', function ($query) use ($ecoleId) {
                        $query->where('statut', 'valide')
                            ->where('ecole_id', $ecoleId);
                    })
                    ->sum('montant_paye');

                if ((float) $montantPaye > 0) {
                    throw ValidationException::withMessages([
                        'statut' => 'Cette créance a déjà reçu un paiement. Annulez d’abord le paiement dans le module financier avant de refuser ou annuler cette demande.',
                    ]);
                }
            }

            // Modifier le statut de la demande.
            $inscription->update([
                'statut'                  => $nouveauStatut,
                'notification_parent_vue' => in_array(
                    $nouveauStatut,
                    ['acceptee', 'refusee', 'annulee']
                ) ? false : true,
            ]);

            // Refus ou annulation : annuler également la créance.
            if (in_array($nouveauStatut, ['refusee', 'annulee'])) {
                if ($fraisActivite) {
                    $fraisActivite->update([
                        'statut' => 'annule',
                    ]);
                }

                return;
            }

            // Aucun traitement financier si la demande reste en attente.
            if ($nouveauStatut !== 'acceptee') {
                return;
            }

            // Vérifier les relations avant la création financière.
            $this->verifierRelationsInscription(
                $inscription,
                $ecoleId
            );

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

            // Vérifier une éventuelle créance déjà existante.
            $fraisActivite = EleveFrais::where(
                'inscription_activite_id',
                $inscription->id
            )
                ->where('ecole_id', $ecoleId)
                ->lockForUpdate()
                ->first();

            // Retrouver ou créer le type de frais de cette école.
            $typeFrais = TypeFrais::where('ecole_id', $ecoleId)
                ->where(
                    'activite_parascolaire_id',
                    $activite->id
                )
                ->first();

            if (! $typeFrais) {
                $typeFrais = TypeFrais::create([
                    'ecole_id'                 => $ecoleId,
                    'activite_parascolaire_id' => $activite->id,
                    'nom'                      => 'Activité parascolaire - ' . $activite->nom,
                    'description'              => 'Frais liés à l’activité parascolaire.',
                    'frequence'                => 'unique',
                    'actif'                    => true,
                ]);
            }

            // Retrouver ou créer le tarif financier de cette école.
            $tarifFrais = TarifFrais::where('ecole_id', $ecoleId)
                ->where('type_frais_id', $typeFrais->id)
                ->where('annee_scolaire_id', $anneeScolaire->id)
                ->where('classe_id', $eleve->classe_id)
                ->first();

            if (! $tarifFrais) {
                $tarifFrais = TarifFrais::create([
                    'ecole_id'          => $ecoleId,
                    'type_frais_id'     => $typeFrais->id,
                    'annee_scolaire_id' => $anneeScolaire->id,
                    'classe_id'         => $eleve->classe_id,
                    'montant'           => $montant,
                    'date_debut'        => now()->toDateString(),
                    'date_fin'          => null,
                    'actif'             => true,
                ]);
            }

            // Vérifier que les éléments financiers sont bien ceux de l'école.
            abort_unless(
                (int) $typeFrais->ecole_id === $ecoleId
                && (int) $tarifFrais->ecole_id === $ecoleId,
                403
            );

            // Créer la créance si elle n'existe pas déjà.
            if (! $fraisActivite) {
                $fraisActivite = EleveFrais::create([
                    'ecole_id'                => $ecoleId,
                    'inscription_activite_id' => $inscription->id,
                    'eleve_id'                => $eleve->id,
                    'tarif_frais_id'          => $tarifFrais->id,
                    'libelle'                 => 'Activité parascolaire : ' . $activite->nom,
                    'cle_periode'             => 'ACT-' . $inscription->id,
                    'montant_du'              => $montant,
                    'mois'                    => null,
                    'annee'                   => now()->year,
                    'date_echeance'           => null,
                    'statut'                  => 'impaye',
                ]);
            }

            // Réactiver une ancienne créance annulée.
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
     * Marquer une notification comme vue et afficher les détails.
     */
    public function voirNotification(InscriptionActivite $inscription)
    {
        $this->verifierPermission('parascolaires.inscrire');

        $ecoleId = $this->ecoleId();

        $this->verifierInscription($inscription);

        $this->verifierRelationsInscription(
            $inscription,
            $ecoleId
        );

        // Marquer la notification comme vue.
        $inscription->notification_vue = true;
        $inscription->save();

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