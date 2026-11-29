<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeFrais extends Model
{
    protected $table = 'types_frais';

    protected $fillable = [
        'activite_parascolaire_id',
        'nom',
        'description',
        'frequence',
        'actif',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    // Un type de frais peut avoir plusieurs tarifs.
    public function tarifs(): HasMany
    {
        return $this->hasMany(TarifFrais::class, 'type_frais_id');
    }

    // Activité parascolaire associée à ce type de frais.
    public function activiteParascolaire(): BelongsTo
    {
        return $this->belongsTo(
            ActiviteParascolaire::class,
            'activite_parascolaire_id'
        );
    }
}