<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Models\Role as SpatieRole;

class Role extends SpatieRole
{
    protected $fillable = [
        'name',
        'guard_name',
        'team_id',
    ];

    /**
     * Établissement propriétaire du rôle.
     * Null signifie que le rôle est global.
     */
    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class, 'team_id');
    }
}