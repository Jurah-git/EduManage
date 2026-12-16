<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EleveFrais extends Model
{
    protected $table = 'eleves_frais';

    protected $fillable = [
        'eleve_id',
        'tarif_frais_id',
        'inscription_activite_id',
        'libelle',
        'cle_periode',
        'montant_du',
        'mois',
        'annee',
        'date_echeance',
        'statut',
        'ecole_id',
    ];

    protected function casts(): array
    {
        return [
            'montant_du'    => 'decimal:2',
            'date_echeance' => 'date',
            'mois'          => 'integer',
            'annee'         => 'integer',
        ];
    }

    /**
     * Protection des donnees financieres multi-ecoles.
     */
    protected static function booted(): void
    {
        static::saving(function (EleveFrais $frais): void {

            if (!$frais->ecole_id || (int) $frais->ecole_id <= 0) {
                throw ValidationException::withMessages([
                    'ecole_id' => "L'établissement du frais est obligatoire.",
                ]);
            }

            $ecoleId = (int) $frais->ecole_id;

            $db = $frais->getConnection();

            if (!$db->table('ecoles')
                ->where('id', $ecoleId)
                ->whereNull('deleted_at')
                ->exists()) {

                throw ValidationException::withMessages([
                    'ecole_id' => "L'établissement du frais est introuvable.",
                ]);
            }

            // Interdire le transfert financier entre etablissements.
            if ($frais->exists
                && $frais->isDirty('ecole_id')
                && (int) $frais->getOriginal('ecole_id') !== $ecoleId) {

                throw ValidationException::withMessages([
                    'ecole_id' => "Le changement d'établissement d'un frais existant est interdit.",
                ]);
            }

            // Verifier l'eleve.
            $eleve = $db->table('eleves')
                ->where('id', $frais->eleve_id)
                ->where('ecole_id', $ecoleId)
                ->first();

            if (!$eleve) {
                throw ValidationException::withMessages([
                    'eleve_id' => "L'élève n'appartient pas à cet établissement.",
                ]);
            }

            // Verifier le tarif lorsqu'il est renseigne.
            if ($frais->tarif_frais_id !== null) {

                $tarif = $db->table('tarifs_frais')
                    ->where('id', $frais->tarif_frais_id)
                    ->where('ecole_id', $ecoleId)
                    ->first();

                if (!$tarif) {
                    throw ValidationException::withMessages([
                        'tarif_frais_id' => "Le tarif n'appartient pas à cet établissement.",
                    ]);
                }

                $typeValide = $db->table('types_frais')
                    ->where('id', $tarif->type_frais_id)
                    ->where('ecole_id', $ecoleId)
                    ->exists();

                if (!$typeValide) {
                    throw ValidationException::withMessages([
                        'tarif_frais_id' => "Le type de frais n'appartient pas à cet établissement.",
                    ]);
                }
            }

            // Verifier l'inscription parascolaire si elle existe.
            if ($frais->inscription_activite_id !== null) {

                $inscriptionValide = $db
                    ->table('inscriptions_activites')
                    ->where('id', $frais->inscription_activite_id)
                    ->where('ecole_id', $ecoleId)
                    ->where('eleve_id', $frais->eleve_id)
                    ->exists();

                if (!$inscriptionValide) {
                    throw ValidationException::withMessages([
                        'inscription_activite_id' => "L'inscription parascolaire ne correspond pas à cet élève ou à cet établissement.",
                    ]);
                }
            }

            // Verifier le montant.
            $montant = $frais->getAttributes()['montant_du'] ?? null;

            if (!is_numeric($montant) || (float) $montant < 0) {
                throw ValidationException::withMessages([
                    'montant_du' => "Le montant du frais doit être positif ou nul.",
                ]);
            }

            // Verifier le statut.
            if (!in_array($frais->statut, [
                'impaye',
                'partiel',
                'paye',
                'annule',
            ], true)) {

                throw ValidationException::withMessages([
                    'statut' => "Le statut financier est invalide.",
                ]);
            }
        });
    }

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id')->withTrashed();
    }

    public function tarifFrais(): BelongsTo
    {
        return $this->belongsTo(TarifFrais::class, 'tarif_frais_id');
    }

    public function detailsPaiements(): HasMany
    {
        return $this->hasMany(
            DetailPaiement::class,
            'eleve_frais_id'
        );
    }

    public function inscriptionActivite(): BelongsTo
    {
        return $this->belongsTo(
            InscriptionActivite::class,
            'inscription_activite_id'
        );
    }
}
