<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Message extends Model
{
    protected $fillable = [
        'conversation_id',
        'sender_id',
        'contenu',
        'read_at',
        'ecole_id',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function ecole(): BelongsTo
    {
        return $this->belongsTo(Ecole::class);
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * Expéditeur : inclut aussi les comptes supprimés.
     */
    public function expediteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id')
            ->withTrashed();
    }

    /**
     * Utilisateurs ayant masqué ce message.
     */
    public function masquages(): HasMany
    {
        return $this->hasMany(MessageUserHide::class);
    }
}