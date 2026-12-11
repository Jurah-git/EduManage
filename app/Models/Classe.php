<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classe extends Model
{
    protected $fillable = [
        'nom',
        'ecole_id',
    ];

    /**
     * Établissement de la classe.
     */
    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    /**
     * Élèves de la classe.
     */
    public function eleves(): HasMany
    {
        return $this->hasMany(Eleve::class);
    }

    /**
     * Matières de la classe.
     */
    public function matieres(): BelongsToMany
    {
        return $this->belongsToMany(Matiere::class, 'classe_matiere')
            ->withPivot('ordre')
            ->withTimestamps()
            ->orderByPivot('ordre', 'asc');
    }

    /**
     * Inscriptions de la classe.
     */
    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'classe_id');
    }

    /**
     * Emplois du temps de la classe.
     */
    public function emploisTemps(): HasMany
    {
        return $this->hasMany(EmploiTemps::class, 'classe_id');
    }
}