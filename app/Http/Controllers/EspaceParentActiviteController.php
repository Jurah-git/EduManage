<?php
namespace App\Http\Controllers;

use App\Models\ActiviteParascolaire;
use App\Models\AnneeScolaire;
use App\Models\EleveFrais;
use App\Models\InscriptionActivite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EspaceParentActiviteController extends Controller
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
     * Afficher les activités disponibles.
     */
    public function index(Request $request)
    {
        $parent = $this->parentConnecte($request);

        $ecoleId = $parent->ecole_id;

        $parent->load([
            'eleves' => function ($query) use ($ecoleId) {
                $query->where('eleves.ecole_id', $ecoleId);
            },
        ]);

        $activites = ActiviteParascolaire::where('ecole_id', $ecoleId)
            ->where('actif', true)
            ->orderBy('nom')
            ->get();

        $anneeActive = AnneeScolaire::where('ecole_id', $ecoleId)
            ->where('active', true)
            ->first();

        return view('parent.activites.index', compact(
            'parent',
            'activites',
            'anneeActive'
        ));
    }

    /**
     * Enregistrer une demande d'inscription.
     */
    public function store(Request $request)
    {
        $parent = $this->parentConnecte($request);

        $ecoleId = $parent->ecole_id;

        $validated = $request->validate([
            'eleve_id'                 => [
                'required',
                'integer',
            ],
            'activite_parascolaire_id' => [
                'required',
                'integer',
            ],
        ]);

        // Vérifier que l'enfant appartient au parent
        // et au même établissement.
        $eleve = $parent->eleves()
            ->where('eleves.id', $validated['eleve_id'])
            ->where('eleves.ecole_id', $ecoleId)
            ->first();

        abort_if(
            ! $eleve,
            403,
            'Vous ne pouvez pas inscrire cet élève.'
        );

        // Vérifier que l'activité appartient à l'établissement.
        $activite = ActiviteParascolaire::where('ecole_id', $ecoleId)
            ->where('actif', true)
            ->findOrFail($validated['activite_parascolaire_id']);

        // Récupérer l'année scolaire active de cet établissement.
        $annee = AnneeScolaire::where('ecole_id', $ecoleId)
            ->where('active', true)
            ->first();

        if (! $annee) {
            throw ValidationException::withMessages([
                'activite_parascolaire_id' =>
                'Aucune année scolaire active n’est disponible.',
            ]);
        }

        // Empêcher une double demande, sauf si la précédente
        // a été annulée.
        $dejaInscrit = InscriptionActivite::where('ecole_id', $ecoleId)
            ->where('eleve_id', $eleve->id)
            ->where('activite_parascolaire_id', $activite->id)
            ->where('annee_scolaire_id', $annee->id)
            ->where('statut', '!=', 'annulee')
            ->exists();

        if ($dejaInscrit) {
            throw ValidationException::withMessages([
                'activite_parascolaire_id' =>
                'Cet élève possède déjà une demande active pour cette activité cette année.',
            ]);
        }

        InscriptionActivite::create([
            'ecole_id'                 => $ecoleId,
            'eleve_id'                 => $eleve->id,
            'activite_parascolaire_id' => $activite->id,
            'annee_scolaire_id'        => $annee->id,
            'date_demande'             => now()->toDateString(),
            'tarif_applique'           => $activite->tarif_indicatif ?? 0,
            'statut'                   => 'en_attente',
        ]);

        return redirect()
            ->route('parent.activites.demandes')
            ->with(
                'success',
                'Votre demande d’inscription a été envoyée avec succès.'
            );
    }

    /**
     * Afficher uniquement les demandes du parent connecté.
     */
    public function mesDemandes(Request $request)
    {
        $parent = $this->parentConnecte($request);

        $ecoleId = $parent->ecole_id;

        $elevesIds = $parent->eleves()
            ->where('eleves.ecole_id', $ecoleId)
            ->pluck('eleves.id');

        // Marquer comme lues uniquement les notifications
        // des demandes appartenant à cet établissement.
        InscriptionActivite::where('ecole_id', $ecoleId)
            ->whereIn('eleve_id', $elevesIds)
            ->whereIn('statut', ['acceptee', 'refusee', 'annulee'])
            ->where('notification_parent_vue', false)
            ->update([
                'notification_parent_vue' => true,
            ]);

        $demandes = InscriptionActivite::with([
            'eleve'         => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
            'activite'      => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
            'anneeScolaire' => function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            },
        ])
            ->where('ecole_id', $ecoleId)
            ->whereIn('eleve_id', $elevesIds)
            ->latest()
            ->get();

        return view('parent.activites.demandes', compact(
            'parent',
            'demandes'
        ));
    }

    /**
     * Permettre au parent d'annuler une demande en attente.
     */
    public function annuler(
        Request $request,
        InscriptionActivite $inscription
    ) {
        $parent = $this->parentConnecte($request);

        $ecoleId = $parent->ecole_id;

        // Vérifier que la demande appartient à l'établissement.
        abort_if(
            (int) $inscription->ecole_id !== (int) $ecoleId,
            404
        );

        // Vérifier que la demande concerne l'un de ses enfants.
        $appartientAuParent = $parent->eleves()
            ->where('eleves.id', $inscription->eleve_id)
            ->where('eleves.ecole_id', $ecoleId)
            ->exists();

        abort_if(
            ! $appartientAuParent,
            403,
            'Vous ne pouvez pas annuler cette demande.'
        );

        if ($inscription->statut !== 'en_attente') {
            return redirect()
                ->route('parent.activites.demandes')
                ->with(
                    'error',
                    'Seules les demandes en attente peuvent être annulées.'
                );
        }

        DB::transaction(function () use (
            $inscription,
            $ecoleId,
            $parent
        ) {
            // Recharger et verrouiller la demande.
            $demande = InscriptionActivite::where('ecole_id', $ecoleId)
                ->whereKey($inscription->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Revérifier l'appartenance au parent.
            $appartientAuParent = $parent->eleves()
                ->where('eleves.id', $demande->eleve_id)
                ->where('eleves.ecole_id', $ecoleId)
                ->exists();

            abort_if(
                ! $appartientAuParent,
                403,
                'Vous ne pouvez pas annuler cette demande.'
            );

            if ($demande->statut !== 'en_attente') {
                throw ValidationException::withMessages([
                    'annulation' =>
                    'Cette demande n’est plus en attente et ne peut pas être annulée.',
                ]);
            }

            // Vérifier les relations de la demande.
            $relationsValides = ActiviteParascolaire::where(
                'ecole_id',
                $ecoleId
            )
                ->whereKey($demande->activite_parascolaire_id)
                ->exists()
            && AnneeScolaire::where('ecole_id', $ecoleId)
                ->whereKey($demande->annee_scolaire_id)
                ->exists();

            abort_unless(
                $relationsValides,
                403,
                'Les informations de cette demande sont invalides.'
            );

            // Rechercher une éventuelle créance liée
            // à cette inscription et à cet établissement.
            $fraisActivite = EleveFrais::where('ecole_id', $ecoleId)
                ->where('eleve_id', $demande->eleve_id)
                ->where('inscription_activite_id', $demande->id)
                ->lockForUpdate()
                ->first();

            if ($fraisActivite) {
                $montantPaye = (float) $fraisActivite
                    ->detailsPaiements()
                    ->whereHas('paiement', function ($query) use ($ecoleId) {
                        $query->where('ecole_id', $ecoleId)
                            ->where('statut', 'valide');
                    })
                    ->sum('montant_paye');

                if ($montantPaye > 0) {
                    throw ValidationException::withMessages([
                        'annulation' =>
                        'Cette activité a déjà reçu un paiement validé. Contactez l’administration pour régulariser la situation.',
                    ]);
                }

                $fraisActivite->update([
                    'statut' => 'annule',
                ]);
            }

            // Conserver la demande avec le statut annulée.
            $demande->update([
                'statut'                  => 'annulee',
                'notification_parent_vue' => true,
            ]);
        });

        return redirect()
            ->route('parent.activites.demandes')
            ->with(
                'success',
                'Votre demande d’inscription a bien été annulée.'
            );
    }
}