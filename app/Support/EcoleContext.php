<?php
namespace App\Support;

use Illuminate\Support\Facades\Auth;

class EcoleContext
{
    /**
     * Retourne l'identifiant de l'école de l'utilisateur connecté.
     */
    public static function id(): ?int
    {
        $user = Auth::user();

        if (! $user || ! $user->ecole_id) {
            return null;
        }

        return (int) $user->ecole_id;
    }

    /**
     * Vérifie si un utilisateur appartient à une école.
     */
    public static function hasEcole(): bool
    {
        return self::id() !== null;
    }

    /**
     * Vérifie si l'utilisateur est Super Administrateur SaaS.
     */
    public static function isSuperAdmin(): bool
    {
        $user = Auth::user();

        return $user !== null
        && $user->hasRole('Super Administrateur SaaS');
    }
}