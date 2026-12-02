<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, SoftDeletes {
        HasRoles::hasPermissionTo as protected hasPermissionToViaSpatie;
    }

    /**
     * Champs modifiables
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'photo',
        'telephone',
        'sexe',
        'date_naissance',
        'adresse',
        'fonction',
        'statut',
    ];

    /**
     * Champs cachés
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Conversions automatiques
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_naissance' => 'date',
            'statut' => 'boolean',
        ];
    }

    /**
     * Vérification des permissions
     */
    public function hasPermissionTo($permission, $guardName = null): bool
    {
        if (
            $this->exists &&
            (
                (int) $this->id === 1 ||
                $this->hasRole('Administrateur')
            )
        ) {
            return true;
        }

        return $this->hasPermissionToViaSpatie($permission, $guardName);
    }

    /**
     * Vérification personnalisée d'une permission
     */
    public function aPermission(string $permission): bool
    {
        if (!$this->exists) {
            return false;
        }

        return $this->hasPermissionTo($permission, 'web');
    }

    /**
     * Relation avec l'élève
     */
    public function eleve(): HasOne
    {
        return $this->hasOne(Eleve::class, 'user_id');
    }

    /**
     * Relation avec le parent
     */
    public function parentEleve(): HasOne
    {
        return $this->hasOne(ParentEleve::class, 'user_id');
    }

    /**
     * Messages envoyés
     */
    public function messagesEnvoyes(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Emprunts
     */
    public function emprunts(): HasMany
    {
        return $this->hasMany(Emprunt::class, 'user_id');
    }
}