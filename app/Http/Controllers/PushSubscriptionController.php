<?php

namespace App\Http\Controllers;

use App\Models\PushSubscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PushSubscriptionController extends Controller
{
    public function store(Request $request)
    {
        $user = Auth::user();
        abort_unless($user, 401);

        $validated = $request->validate([
            'endpoint'        => ['required', 'url', 'max:2000'],
            'keys.p256dh'     => ['required', 'string', 'max:255'],
            'keys.auth'       => ['required', 'string', 'max:255'],
            'contentEncoding' => ['nullable', 'string', 'max:50'],
        ]);

        $endpoint = $validated['endpoint'];
        $hash = hash('sha256', $endpoint);

        // Un navigateur partagé doit associer son abonnement
        // au compte actuellement connecté.
        PushSubscription::updateOrCreate(
            ['endpoint_hash' => $hash],
            [
                'user_id' => $user->id,
                'endpoint' => $endpoint,
                'public_key' => $validated['keys']['p256dh'],
                'auth_token' => $validated['keys']['auth'],
                'content_encoding' => $validated['contentEncoding'] ?? 'aes128gcm',
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Notifications Push associées au compte connecté.',
        ]);
    }

    public function destroy(Request $request)
    {
        $user = Auth::user();
        abort_unless($user, 401);

        $validated = $request->validate([
            'endpoint' => ['required', 'url', 'max:2000'],
        ]);

        PushSubscription::where('user_id', $user->id)
            ->where('endpoint_hash', hash('sha256', $validated['endpoint']))
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Notifications Push désactivées.',
        ]);
    }
}