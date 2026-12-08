<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Annonce;
use App\Models\InscriptionActivite;
use Illuminate\Http\Request;

class NotificationSoundController extends Controller
{
    public function check(Request $request)
    {
        $user = $request->user();
        $parent = $user->parentEleve;

        $messageQuery = Message::query()
            ->where('sender_id', '!=', $user->id)
            ->whereNull('read_at');

        if ((int) $user->id !== 1 && $parent) {
            $messageQuery->whereHas('conversation', function ($query) use ($parent) {
                $query->where('parent_id', $parent->id);
            });
        } elseif ((int) $user->id !== 1) {
            $messageQuery->whereRaw('1 = 0');
        }

        $messages = $messageQuery->count();

        $announcements = 0;
        $activities = 0;
        $parentActivities = 0;

        if ((int) $user->id !== 1 && $parent) {
            $announcements = Annonce::query()
                ->where('statut', 'publie')
                ->whereIn('public_cible', ['tous', 'parents'])
                ->whereNotNull('date_publication')
                ->where('date_publication', '<=', now())
                ->whereDoesntHave('lecturesParents', function ($query) use ($parent) {
                    $query->where('parent_id', $parent->id)
                        ->whereNotNull('read_at');
                })
                ->count();

            $elevesIds = $parent->eleves()->pluck('eleves.id');

            $parentActivities = InscriptionActivite::query()
                ->whereIn('eleve_id', $elevesIds)
                ->whereIn('statut', ['acceptee', 'refusee', 'annulee'])
                ->where('notification_parent_vue', false)
                ->count();
        }

        if ((int) $user->id === 1) {
            $activities = InscriptionActivite::query()
                ->where('statut', 'en_attente')
                ->where('notification_vue', false)
                ->count();
        }

        return response()->json([
            'messages' => $messages,
            'total' => $messages + $announcements + $activities + $parentActivities,
        ])->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }
}