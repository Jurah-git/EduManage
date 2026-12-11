<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Salle extends Model
{
    protected $fillable = [
        'code',
        'nom',
        'batiment',
        'etage',
        'capacite',
        'type',
        'statut',
        'description',
        'ecole_id',
    ];

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    protected static function booted(): void
    {
        static::created(function (Salle $salle) {
            if (empty($salle->code)) {
                $salle->code = 'SAL-' . str_pad(
                    (string) $salle->id,
                    4,
                    '0',
                    STR_PAD_LEFT
                );

                $salle->saveQuietly();
            }
        });
    }
}