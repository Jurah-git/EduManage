<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id');
    }

    public function tarifFrais(): BelongsTo
    {
        return $this->belongsTo(TarifFrais::class, 'tarif_frais_id');
    }

    public function detailsPaiements(): HasMany
    {
        return $this->hasMany(DetailPaiement::class, 'eleve_frais_id');
    }

    public function inscriptionActivite(): BelongsTo
    {
        return $this->belongsTo(
            InscriptionActivite::class,
            'inscription_activite_id'
        );
    }
}