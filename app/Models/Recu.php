<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Recu extends Model
{
    protected $table = 'recus';

    protected $fillable = [
        'paiement_id',
        'numero_recu',
        'date_emission',
        'observations',
        'ecole_id',
    ];

    protected function casts(): array
    {
        return [
            'date_emission' => 'datetime',
        ];
    }

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    public function paiement(): BelongsTo
    {
        return $this->belongsTo(Paiement::class, 'paiement_id');
    }
}