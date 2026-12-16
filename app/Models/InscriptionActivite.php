<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InscriptionActivite extends Model
{
    protected $table = 'inscriptions_activites';

    protected $fillable = [
        'eleve_id',
        'activite_parascolaire_id',
        'annee_scolaire_id',
        'date_demande',
        'tarif_applique',
        'statut',
        'observations',
        'notification_parent_vue',
        'ecole_id',
    ];

    protected $casts = [
        'date_demande'   => 'date',
        'tarif_applique' => 'decimal:2',
    ];

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id')->withTrashed();
    }

    public function activite(): BelongsTo
    {
        return $this->belongsTo(
            ActiviteParascolaire::class,
            'activite_parascolaire_id'
        );
    }

    public function anneeScolaire(): BelongsTo
    {
        return $this->belongsTo(
            AnneeScolaire::class,
            'annee_scolaire_id'
        );
    }

    public function eleveFrais(): HasOne
    {
        return $this->hasOne(
            EleveFrais::class,
            'inscription_activite_id'
        );
    }
}