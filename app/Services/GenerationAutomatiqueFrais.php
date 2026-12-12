<?php

namespace App\Services;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\EleveFrais;
use App\Models\Inscription;
use App\Models\TarifFrais;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GenerationAutomatiqueFrais
{
    /**
     * Générer les frais d'une inscription validée.
     */
    public function genererFraisInscription(
        Inscription $inscription
    ): int {
        if ($inscription->statut !== 'validee') {
            return 0;
        }

        $eleve = $inscription->eleve;

        if (!$eleve || !$eleve->ecole_id) {
            throw ValidationException::withMessages([
                'eleve' => "L'élève est introuvable ou ne possède aucun établissement.",
            ]);
        }

        $ecoleId = (int) $eleve->ecole_id;

        if (
            !$inscription->ecole_id
            || (int) $inscription->ecole_id !== $ecoleId
        ) {
            throw ValidationException::withMessages([
                'inscription' => "L'inscription et l'élève doivent appartenir au même établissement.",
            ]);
        }

        $classeValide = Classe::where('id', $inscription->classe_id)
            ->where('ecole_id', $ecoleId)
            ->exists();

        if (!$classeValide) {
            throw ValidationException::withMessages([
                'classe_id' => "La classe n'appartient pas à cet établissement.",
            ]);
        }

        $anneeValide = AnneeScolaire::where(
                'id',
                $inscription->annee_scolaire_id
            )
            ->where('ecole_id', $ecoleId)
            ->exists();

        if (!$anneeValide) {
            throw ValidationException::withMessages([
                'annee_scolaire_id' => "L'année scolaire n'appartient pas à cet établissement.",
            ]);
        }

        $dateInscription = Carbon::parse(
            $inscription->date_inscription
        );

        if ($inscription->type === 'nouvelle_inscription') {

            $nomType = "Frais d'inscription";
            $clePeriode = 'INS-UNIQUE';
            $frequencesAcceptees = ['unique', 'annuelle'];

        } elseif ($inscription->type === 'reinscription') {

            $nomType = 'Frais de réinscription';
            $clePeriode = 'INS-' . $inscription->annee_scolaire_id;
            $frequencesAcceptees = ['annuelle'];

        } else {

            throw ValidationException::withMessages([
                'type' => "Le type d'inscription est invalide.",
            ]);
        }

        return DB::transaction(function () use (
            $inscription,
            $ecoleId,
            $dateInscription,
            $nomType,
            $clePeriode,
            $frequencesAcceptees
        ) {

            $eleveVerrouille = DB::table('eleves')
                ->where('id', $inscription->eleve_id)
                ->where('ecole_id', $ecoleId)
                ->lockForUpdate()
                ->first();

            if (!$eleveVerrouille) {
                throw ValidationException::withMessages([
                    'eleve' => "L'élève n'appartient plus à cet établissement.",
                ]);
            }

            $tarifs = TarifFrais::with('typeFrais')
                ->where('ecole_id', $ecoleId)
                ->where(
                    'annee_scolaire_id',
                    $inscription->annee_scolaire_id
                )
                ->where('classe_id', $inscription->classe_id)
                ->where('actif', true)
                ->where(function ($query) use ($dateInscription) {
                    $query->whereNull('date_debut')
                        ->orWhereDate(
                            'date_debut',
                            '<=',
                            $dateInscription
                        );
                })
                ->where(function ($query) use ($dateInscription) {
                    $query->whereNull('date_fin')
                        ->orWhereDate(
                            'date_fin',
                            '>=',
                            $dateInscription
                        );
                })
                ->whereHas('typeFrais', function ($query) use (
                    $ecoleId,
                    $nomType,
                    $frequencesAcceptees
                ) {
                    $query->where('ecole_id', $ecoleId)
                        ->where('nom', $nomType)
                        ->whereIn(
                            'frequence',
                            $frequencesAcceptees
                        )
                        ->where('actif', true);
                })
                ->get();

            if ($tarifs->isEmpty()) {
                throw ValidationException::withMessages([
                    'tarif_frais' => "Aucun tarif actif correspondant à {$nomType} n'a été trouvé pour cet établissement, cette classe et cette année scolaire.",
                ]);
            }

            // Une inscription initiale ne doit être facturée
            // qu'une seule fois pour le même élève.
            if ($clePeriode === 'INS-UNIQUE') {

                $dejaCree = EleveFrais::where(
                        'ecole_id',
                        $ecoleId
                    )
                    ->where('eleve_id', $inscription->eleve_id)
                    ->where('cle_periode', 'INS-UNIQUE')
                    ->whereHas(
                        'tarifFrais.typeFrais',
                        function ($query) use ($ecoleId) {
                            $query->where('ecole_id', $ecoleId)
                                ->where(
                                    'nom',
                                    "Frais d'inscription"
                                );
                        }
                    )
                    ->exists();

                if ($dejaCree) {
                    return 0;
                }
            }

            $crees = 0;

            foreach ($tarifs as $tarif) {

                if (
                    !$tarif->typeFrais
                    || (int) $tarif->ecole_id !== $ecoleId
                    || (int) $tarif->typeFrais->ecole_id !== $ecoleId
                    || !is_numeric($tarif->montant)
                    || (float) $tarif->montant < 0
                ) {
                    throw ValidationException::withMessages([
                        'tarif_frais' => "Un tarif financier est invalide ou appartient à un autre établissement.",
                    ]);
                }

                $dateEcheance = $tarif->date_debut
                    ? Carbon::parse($tarif->date_debut)
                    : $dateInscription->copy();

                $frais = EleveFrais::firstOrCreate(
                    [
                        'ecole_id' => $ecoleId,
                        'eleve_id' => $inscription->eleve_id,
                        'tarif_frais_id' => $tarif->id,
                        'cle_periode' => $clePeriode,
                    ],
                    [
                        'libelle' => $tarif->typeFrais->nom,
                        'montant_du' => $tarif->montant,
                        'mois' => null,
                        'annee' => $dateInscription->year,
                        'date_echeance' => $dateEcheance->toDateString(),
                        'statut' => 'impaye',
                    ]
                );

                if ($frais->wasRecentlyCreated) {
                    $crees++;
                }
            }

            return $crees;
        });
    }
}