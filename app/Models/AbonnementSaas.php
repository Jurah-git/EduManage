<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AbonnementSaas extends Model
{
    protected $table = 'abonnements_saas';

    protected $fillable = [
        'ecole_id',
        'super_admin_id',
        'ancienne_expiration',
        'nouvelle_expiration',
        'duree_mois',
        'montant',
        'mode_paiement',
        'reference_paiement',
        'observation',
    ];

    protected $casts = [
        'ancienne_expiration' => 'date',
        'nouvelle_expiration' => 'date',
        'montant' => 'decimal:2',
        'duree_mois' => 'integer',
    ];

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    public function superAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'super_admin_id')
            ->withTrashed();
    }
}