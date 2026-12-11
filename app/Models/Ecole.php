<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Ecole extends Model
{
    use SoftDeletes;

    protected $table = 'ecoles';

    protected $fillable = [
        'nom',
        'slug',
        'email',
        'telephone',
        'adresse',
        'logo',
        'statut',
        'date_expiration',
    ];

    protected $casts = [
        'date_expiration' => 'date',
        'deleted_at'      => 'datetime',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function settings(): HasOne
    {
        return $this->hasOne(EcoleSetting::class);
    }
}