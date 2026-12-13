<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Exceptions\PermissionDoesNotExist;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasRoles, SoftDeletes {
        HasRoles::hasPermissionTo as hasPermissionToViaSpatie;
    }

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
        'ecole_id',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'date_naissance' => 'date',
            'statut' => 'boolean',
        ];
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (empty($this->photo)) {
            return null;
        }

        if (str_starts_with($this->photo, 'b2:')) {
            try {
                return Storage::disk('b2')->temporaryUrl(
                    substr($this->photo, 3),
                    now()->addMinutes(30)
                );
            } catch (\Throwable $e) {
                report($e);

                return null;
            }
        }

        return Storage::disk('public')->url($this->photo);
    }

    /**
     * Vérifier une permission dans le contexte de l'établissement.
     */
    public function hasPermissionTo($permission, $guardName = null): bool
    {
        try {
            // L'administrateur possède toutes les permissions
            // uniquement dans le contexte de son propre établissement.
            if ($this->exists && $this->ecole_id) {
                $teamId = app(PermissionRegistrar::class)
                    ->getPermissionsTeamId();

                if (
                    $teamId !== null &&
                    (int) $teamId === (int) $this->ecole_id &&
                    $this->hasRole('Administrateur')
                ) {
                    return true;
                }
            }

            return $this->hasPermissionToViaSpatie($permission, $guardName);
        } catch (PermissionDoesNotExist $exception) {
            return false;
        }
    }

    public function aPermission(string $permission): bool
    {
        if (! $this->exists) {
            return false;
        }

        return $this->hasPermissionTo($permission, 'web');
    }

    public function eleve(): HasOne
    {
        return $this->hasOne(Eleve::class, 'user_id');
    }

    public function parentEleve(): HasOne
    {
        return $this->hasOne(ParentEleve::class, 'user_id');
    }

    public function messagesEnvoyes(): HasMany
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    public function emprunts(): HasMany
    {
        return $this->hasMany(Emprunt::class, 'user_id');
    }

    public function pushSubscriptions(): HasMany
    {
        return $this->hasMany(PushSubscription::class);
    }

    public function ecole(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(
            new \App\Notifications\EduManageResetPassword($token)
        );
    }
}