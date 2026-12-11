<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CategorieLivre extends Model
{
    protected $table = 'categories_livres';

    protected $fillable = [
        'nom',
        'description',
        'actif',
        'ecole_id',
    ];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
        ];
    }

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    public function livres(): HasMany
    {
        return $this->hasMany(Livre::class, 'categorie_id');
    }
}