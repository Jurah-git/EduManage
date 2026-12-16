<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Eleve extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nom',
        'prenom',
        'matricule',
        'sexe',
        'date_naissance',
        'classe_id',
        'numero_classe',
        'photo',
        'user_id',
        'ecole_id',
    ];

    /**
     * Établissement de l'élève.
     */
    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    /**
     * Classe de l'élève.
     */
    public function classe(): BelongsTo
    {
        return $this->belongsTo(Classe::class);
    }

    /**
     * Parents de l'élève.
     */
    public function parents(): BelongsToMany
    {
        return $this->belongsToMany(
            ParentEleve::class,
            'eleve_parent',
            'eleve_id',
            'parent_id'
        )
            ->withPivot([
                'lien_parente',
                'responsable_legal',
                'contact_principal',
            ])
            ->withTimestamps();
    }

    /**
     * Compte utilisateur associé.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Inscriptions scolaires.
     */
    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'eleve_id');
    }

    /**
     * Inscriptions aux activités.
     */
    public function inscriptionsActivites(): HasMany
    {
        return $this->hasMany(InscriptionActivite::class, 'eleve_id');
    }

    /**
     * Emprunts de livres.
     */
    public function emprunts(): HasMany
    {
        return $this->hasMany(Emprunt::class, 'eleve_id');
    }

    /**
     * URL de la photo de l'élève.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        return app(\App\Services\ImageStorageService::class)
            ->url($this->photo);
    }
}