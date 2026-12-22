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
        'demo_started_at' => 'datetime',
        'demo_expires_at' => 'datetime',
        'demo_seen_at' => 'datetime',
        'demo_converted_at' => 'datetime',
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

    public function isDemo(): bool
    {
        return $this->demo_started_at !== null && $this->demo_converted_at === null;
    }

    public function scopeClients($query)
    {
        return $query->where(function ($q) {
            $q->whereNull('demo_started_at')->orWhereNotNull('demo_converted_at');
        });
    }

    public function abonnementExpire(): bool
    {
        if ($this->isDemo()) {
            return $this->demo_expires_at === null || $this->demo_expires_at->lte(now());
        }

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