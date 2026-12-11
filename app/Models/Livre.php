<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Livre extends Model
{
    protected $table = 'livres';

    protected $fillable = [
        'categorie_id',
        'titre',
        'auteur',
        'langue',
        'matiere',
        'niveau',
        'type_ouvrage',
        'isbn',
        'editeur',
        'annee_publication',
        'description',
        'emplacement',
        'quantite_totale',
        'quantite_disponible',
        'actif',
        'fichier_pdf',
        'nombre_pages',
        'lecture_en_ligne',
        'ecole_id',
    ];

    protected function casts(): array
    {
        return [
            'annee_publication'   => 'integer',
            'quantite_totale'     => 'integer',
            'quantite_disponible' => 'integer',
            'nombre_pages'        => 'integer',
            'lecture_en_ligne'    => 'boolean',
            'actif'               => 'boolean',
        ];
    }

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(CategorieLivre::class, 'categorie_id');
    }

    public function emprunts(): HasMany
    {
        return $this->hasMany(Emprunt::class, 'livre_id');
    }
}