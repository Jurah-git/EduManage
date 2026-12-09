<?php
namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class NotificationSoundController extends Controller
{
    public function check(Request $request)
    {
        $user   = $request->user();
        $parent = $user->parentEleve;

        $query = Message::query()
            ->with(['conversation', 'expediteur'])
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at');

        if ((int) $user->id === 1) {
            // Messages envoyés par les parents
            $query->whereHas('conversation');
        } elseif ($parent) {
            $query->whereHas('conversation', function ($q) use ($parent) {
                $q->where('parent_id', $parent->id);
            });
        } else {
            $query->whereRaw('1 = 0');
        }

        $messages = $query->latest()->take(10)->get();

        $notifications = $messages->map(function ($message) use ($user) {
            $conversation = $message->conversation;

            return [
                'id'    => 'message-' . $message->id,
                'title' => $message->expediteur?->name ?? 'Nouveau message',
                'body'  => $message->contenu,
                'url'   => (int) $user->id === 1
                    ? route('admin.messagerie.show', $conversation->id)
                    : route('parent.messagerie.index'),
            ];
        })->values();

        return response()->json([
            'messages'      => $messages->count(),
            'total'         => $messages->count(),
            'notifications' => $notifications,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }
}