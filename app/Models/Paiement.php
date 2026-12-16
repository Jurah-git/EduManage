<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Paiement extends Model
{
    protected $table = 'paiements';

    protected $fillable = [
        'numero_paiement',
        'cle_idempotence',
        'empreinte_encaissement',
        'eleve_id',
        'user_id',
        'date_paiement',
        'montant_total',
        'mode_paiement',
        'statut',
        'observations',
        'ecole_id',
    ];

    protected function casts(): array
    {
        return [
            'date_paiement' => 'datetime',
            'montant_total' => 'decimal:2',
        ];
    }

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id')->withTrashed();
    }

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function details(): HasMany
    {
        return $this->hasMany(DetailPaiement::class, 'paiement_id');
    }

    public function recu(): HasOne
    {
        return $this->hasOne(Recu::class, 'paiement_id');
    }

    public function annulation(): HasOne
    {
        return $this->hasOne(AnnulationPaiement::class, 'paiement_id');
    }
}