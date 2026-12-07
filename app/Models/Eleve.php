<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Eleve extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'matricule',
        'sexe',
        'date_naissance',
        'classe_id',
        'numero_classe',
        'photo',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELATION CLASSE
    |--------------------------------------------------------------------------
    */

    public function classe()
    {
        return $this->belongsTo(Classe::class);
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION PARENTS
    |--------------------------------------------------------------------------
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

    /*
    |--------------------------------------------------------------------------
    | RELATION COMPTE UTILISATEUR
    |--------------------------------------------------------------------------
    */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | RELATION INSCRIPTIONS
    |--------------------------------------------------------------------------
    */

    public function inscriptions(): HasMany
    {
        return $this->hasMany(Inscription::class, 'eleve_id');
    }

    public function inscriptionsActivites(): HasMany
    {
        return $this->hasMany(
            InscriptionActivite::class,
            'eleve_id'
        );
    }

    public function emprunts(): HasMany
    {
        return $this->hasMany(Emprunt::class, 'eleve_id');
    }

    /**
     * URL d'affichage de la photo de l'élève.
     * Compatible avec Backblaze B2 et les anciennes photos locales.
     */
    public function getPhotoUrlAttribute(): ?string
    {
        return app(\App\Services\ImageStorageService::class)
            ->url($this->photo);
    }

}