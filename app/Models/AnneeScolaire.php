<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AnneeScolaire extends Model
{
    protected $fillable = [
        'nom',
        'date_debut',
        'date_fin',
        'active',
        'ecole_id',
    ];

    protected $casts = [
        'date_debut' => 'date',
        'date_fin'   => 'date',
        'active'     => 'boolean',
    ];

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    public function inscriptions(): HasMany
    {
        return $this->hasMany(
            Inscription::class,
            'annee_scolaire_id'
        );
    }

    public function inscriptionsActivites(): HasMany
    {
        return $this->hasMany(
            InscriptionActivite::class,
            'annee_scolaire_id'
        );
    }
}