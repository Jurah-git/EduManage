<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Emprunt extends Model
{
    protected $table = 'emprunts';

    protected $fillable = [
        'ecole_id',
        'livre_id',
        'eleve_id',
        'user_id',
        'date_emprunt',
        'date_retour_prevue',
        'date_retour',
        'statut',
        'observations',
    ];

    protected function casts(): array
    {
        return [
            'date_emprunt'       => 'date',
            'date_retour_prevue' => 'date',
            'date_retour'        => 'date',
        ];
    }

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    public function livre(): BelongsTo
    {
        return $this->belongsTo(Livre::class, 'livre_id');
    }

    public function eleve(): BelongsTo
    {
        return $this->belongsTo(Eleve::class, 'eleve_id')->withTrashed();
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function estEnRetard(): bool
    {
        return $this->statut === 'en_cours'
        && $this->date_retour_prevue !== null
        && $this->date_retour_prevue->isBefore(today());
    }
}