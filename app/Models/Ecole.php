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
        'deleted_at' => 'datetime',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function settings(): HasOne
    {
        return $this->hasOne(EcoleSetting::class);
    }

    public function abonnements(): HasMany
    {
        return $this->hasMany(AbonnementSaas::class);
    }

    public function abonnementExpire(): bool
    {
        return $this->date_expiration !== null
            && $this->date_expiration->lt(today());
    }

    public function joursRestants(): ?int
    {
        if (! $this->date_expiration) {
            return null;
        }

        return (int) today()->diffInDays(
            $this->date_expiration,
            false
        );
    }

    public function statutAbonnement(): string
    {
        if ($this->statut !== 'active') {
            return 'suspendu';
        }

        if ($this->abonnementExpire()) {
            return 'expire';
        }

        if (! $this->date_expiration) {
            return 'sans_expiration';
        }

        if ($this->joursRestants() <= 30) {
            return 'bientot_expire';
        }

        return 'actif';
    }

    public function prochaineExpiration(int $dureeMois = 12)
    {
        $base = $this->date_expiration
            && $this->date_expiration->gte(today())
                ? $this->date_expiration->copy()
                : today();

        return $base->addMonthsNoOverflow($dureeMois);
    }
}