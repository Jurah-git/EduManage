<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class NotificationSoundController extends Controller
{
    /**
     * Vérifier les nouveaux messages de l'établissement connecté.
     */
    public function check(Request $request)
    {
        $user = $request->user();

        abort_unless($user && $user->ecole_id, 403, 'Aucun établissement associé à votre compte.');

        $ecoleId = (int) $user->ecole_id;

        $parent = $user->parentEleve;

        $estAdministrateur = (int) $user->id === 1
            || $user->hasRole('Administrateur');

        $query = Message::query()
            ->with([
                'conversation',
                'expediteur' => function ($q) use ($ecoleId) {
                    $q->where('ecole_id', $ecoleId);
                },
            ])
            ->where('ecole_id', $ecoleId)
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at')
            ->whereHas('conversation', function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId);
            });

        if ($estAdministrateur) {
            // Messages envoyés par les parents de cet établissement.
            $query->whereHas('conversation', function ($q) use ($ecoleId) {
                $q->where('ecole_id', $ecoleId);
            });
        } elseif ($parent && (int) $parent->ecole_id === $ecoleId) {
            // Messages de la conversation du parent connecté.
            $query->whereHas('conversation', function ($q) use ($parent, $ecoleId) {
                $q->where('parent_id', $parent->id)
                    ->where('ecole_id', $ecoleId);
            });
        } else {
            // Aucun accès aux notifications de messagerie.
            $query->whereRaw('1 = 0');
        }

        $messages = $query
            ->latest()
            ->take(10)
            ->get();

        $notifications = $messages->map(function ($message) use ($user, $estAdministrateur) {
            $conversation = $message->conversation;

            // Ne jamais construire une URL sans conversation valide.
            if (! $conversation) {
                return null;
            }

            return [
                'id' => 'message-' . $message->id,
                'title' => $message->expediteur?->name ?? 'Nouveau message',
                'body' => $message->contenu,
                'url' => $estAdministrateur
                    ? route('admin.messagerie.show', $conversation->id)
                    : route('parent.messagerie.index'),
            ];
        })->filter()->values();

        return response()->json([
            'messages' => $notifications->count(),
            'total' => $notifications->count(),
            'notifications' => $notifications,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }
}