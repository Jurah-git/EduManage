<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EcoleSetting extends Model
{
    protected $fillable = [
        'nom_ecole',
        'logo',
        'image_fond_contenu',
        'adresse',
        'telephone',
        'email',
        'pointage_config',
    ];

    protected $casts = [
        'pointage_config' => 'array',
    ];

    /**
     * URL d'affichage du logo de l'école.
     */
    public function getLogoUrlAttribute(): ?string
    {
        return app(\App\Services\ImageStorageService::class)
            ->url($this->logo);
    }

    /**
     * URL d'affichage de l'image de fond.
     */
    public function getImageFondContenuUrlAttribute(): ?string
    {
        return app(\App\Services\ImageStorageService::class)
            ->url($this->image_fond_contenu);
    }
}