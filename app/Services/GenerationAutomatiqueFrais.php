<?php

namespace App\Services;

use App\Models\EleveFrais;
use App\Models\Inscription;
use App\Models\TarifFrais;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GenerationAutomatiqueFrais
{
    /**
     * Générer les frais d'inscription ou de réinscription
     * correspondant à une inscription validée.
     */
    public function genererFraisInscription(Inscription $inscription): int
    {
        if ($inscription->statut !== 'validee') {
            return 0;
        }

        $eleve = $inscription->eleve;

        if (!$eleve) {
            throw ValidationException::withMessages([
                'eleve' => "L'élève associé à cette inscription est introuvable.",
            ]);
        }

        $ecoleId = $eleve->ecole_id;
        $dateInscription = Carbon::parse($inscription->date_inscription);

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

        // Rechercher les tarifs actifs correspondant à la classe et à l'année scolaire.
        $tarifs = TarifFrais::with('typeFrais')
            ->where('annee_scolaire_id', $inscription->annee_scolaire_id)
            ->where('classe_id', $inscription->classe_id)
            ->where('actif', true)
            ->where(function ($query) use ($dateInscription) {
                $query->whereNull('date_debut')
                    ->orWhereDate('date_debut', '<=', $dateInscription);
            })
            ->where(function ($query) use ($dateInscription) {
                $query->whereNull('date_fin')
                    ->orWhereDate('date_fin', '>=', $dateInscription);
            })
            ->whereHas('typeFrais', function ($query) use (
                $nomType,
                $frequencesAcceptees
            ) {
                $query->where('nom', $nomType)
                    ->whereIn('frequence', $frequencesAcceptees)
                    ->where('actif', true);
            })
            ->get();

        if ($tarifs->isEmpty()) {
            throw ValidationException::withMessages([
                'tarif_frais' => "Aucun tarif actif correspondant n'a été trouvé pour {$nomType}, pour cette classe et cette année scolaire. Vérifiez le tarif et sa période de validité.",
            ]);
        }

        // Les frais d'inscription initiale ne sont générés qu'une seule fois.
        if ($clePeriode === 'INS-UNIQUE') {
            $dejaCree = EleveFrais::where('ecole_id', $ecoleId)
                ->where('eleve_id', $inscription->eleve_id)
                ->where('cle_periode', 'INS-UNIQUE')
                ->whereHas('tarifFrais.typeFrais', function ($query) {
                    $query->where('nom', "Frais d'inscription");
                })
                ->exists();

            if ($dejaCree) {
                return 0;
            }
        }

        $crees = 0;

        DB::transaction(function () use (
            $inscription,
            $tarifs,
            $clePeriode,
            $dateInscription,
            $ecoleId,
            &$crees
        ) {
            foreach ($tarifs as $tarif) {
                $dateEcheance = $tarif->date_debut
                    ? Carbon::parse($tarif->date_debut)
                    : $dateInscription->copy();

                // Les identifiants déterminent l'existence du frais.
                // Les autres champs sont renseignés lors de sa création.
                $frais = EleveFrais::firstOrCreate(
                    [
                        'ecole_id'       => $ecoleId,
                        'eleve_id'       => $inscription->eleve_id,
                        'tarif_frais_id' => $tarif->id,
                        'cle_periode'    => $clePeriode,
                    ],
                    [
                        'libelle'        => $tarif->typeFrais->nom,
                        'montant_du'     => $tarif->montant,
                        'mois'           => null,
                        'annee'          => $dateInscription->year,
                        'date_echeance'  => $dateEcheance->toDateString(),
                        'statut'         => 'impaye',
                    ]
                );

                if ($frais->wasRecentlyCreated) {
                    $crees++;
                }
            }
        });

        return $crees;
    }
}