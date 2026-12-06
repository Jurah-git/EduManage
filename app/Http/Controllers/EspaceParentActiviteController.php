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
     * Afficher les activités disponibles.
     */
    public function index(Request $request)
    {
        $parent = $request->user()->parentEleve;

        abort_if(
            ! $parent,
            403,
            'Aucune fiche parent associée à votre compte.'
        );

        $parent->load('eleves');

        $activites = ActiviteParascolaire::where('actif', true)
            ->orderBy('nom')
            ->get();

        $anneeActive = AnneeScolaire::where('active', true)->first();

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
        $parent = $request->user()->parentEleve;

        abort_if(
            ! $parent,
            403,
            'Aucune fiche parent associée à votre compte.'
        );

        $validated = $request->validate([
            'eleve_id'                 => ['required', 'integer'],
            'activite_parascolaire_id' => ['required', 'integer'],
        ]);

        // Vérifier que l'enfant appartient bien au parent connecté.
        $eleve = $parent->eleves()
            ->where('eleves.id', $validated['eleve_id'])
            ->first();

        abort_if(
            ! $eleve,
            403,
            'Vous ne pouvez pas inscrire cet élève.'
        );

        // Vérifier que l'activité est disponible.
        $activite = ActiviteParascolaire::where('actif', true)
            ->findOrFail($validated['activite_parascolaire_id']);

        // Récupérer l'année scolaire active.
        $annee = AnneeScolaire::where('active', true)->first();

        if (! $annee) {
            throw ValidationException::withMessages([
                'activite_parascolaire_id' =>
                'Aucune année scolaire active n’est disponible.',
            ]);
        }

        // Empêcher une double demande, sauf si la précédente a été annulée.
        $dejaInscrit = InscriptionActivite::where(
            'eleve_id',
            $eleve->id
        )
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
        $parent = $request->user()->parentEleve;

        abort_if(! $parent, 403);

        $elevesIds = $parent->eleves()
            ->pluck('eleves.id');

        // Marquer comme lues les notifications de réponse.
        InscriptionActivite::whereIn('eleve_id', $elevesIds)
            ->whereIn('statut', ['acceptee', 'refusee', 'annulee'])
            ->where('notification_parent_vue', false)
            ->update([
                'notification_parent_vue' => true,
            ]);

        $demandes = InscriptionActivite::with([
            'eleve',
            'activite',
            'anneeScolaire',
        ])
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
        $parent = $request->user()->parentEleve;

        abort_if(
            ! $parent,
            403,
            'Aucune fiche parent associée à votre compte.'
        );

        // Vérifier que la demande concerne bien l'un de ses enfants.
        $appartientAuParent = $parent->eleves()
            ->where('eleves.id', $inscription->eleve_id)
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

        DB::transaction(function () use ($inscription) {
            // Recharger et verrouiller la demande pendant l'opération.
            $demande = InscriptionActivite::whereKey($inscription->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($demande->statut !== 'en_attente') {
                throw ValidationException::withMessages([
                    'annulation' =>
                    'Cette demande n’est plus en attente et ne peut pas être annulée.',
                ]);
            }

            // Rechercher une éventuelle créance liée à cette inscription.
            $fraisActivite = EleveFrais::where(
                'inscription_activite_id',
                $demande->id
            )
                ->lockForUpdate()
                ->first();

            if ($fraisActivite) {
                $montantPaye = (float) $fraisActivite
                    ->detailsPaiements()
                    ->whereHas('paiement', function ($query) {
                        $query->where('statut', 'valide');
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

            // Conserver la demande dans la base avec le statut annulée.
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