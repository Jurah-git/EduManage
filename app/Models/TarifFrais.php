<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TarifFrais extends Model
{
    protected $table = 'tarifs_frais';

    protected $fillable = [
        'type_frais_id',
        'annee_scolaire_id',
        'classe_id',
        'montant',
        'date_debut',
        'date_fin',
        'actif',
        'ecole_id',
    ];

    protected function casts(): array
    {
        return [
            'montant'    => 'decimal:2',
            'date_debut' => 'date',
            'date_fin'   => 'date',
            'actif'      => 'boolean',
        ];
    }

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    public function typeFrais(): BelongsTo
    {
        return $this->belongsTo(TypeFrais::class, 'type_frais_id');
    }

    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(AnneeScolaire::class, 'annee_scolaire_id');
    }

    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class, 'classe_id');
    }

    public function elevesFrais(): HasMany
    {
        return $this->hasMany(EleveFrais::class, 'tarif_frais_id');
    }
}