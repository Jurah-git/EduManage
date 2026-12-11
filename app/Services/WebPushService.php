<?php

namespace App\Services;

use App\Models\PushSubscription;
use Illuminate\Support\Facades\Log;
use Minishlink\WebPush\Subscription;
use Minishlink\WebPush\WebPush;

class WebPushService
{
    protected function createWebPush(): WebPush
    {
        $config = config('services.webpush');

        if (
            empty($config['subject']) ||
            empty($config['public_key']) ||
            empty($config['private_key'])
        ) {
            throw new \RuntimeException('Configuration VAPID incomplète.');
        }

        return new WebPush([
            'VAPID' => [
                'subject' => $config['subject'],
                'publicKey' => $config['public_key'],
                'privateKey' => $config['private_key'],
            ],
        ]);
    }

    /**
     * Notification à un utilisateur précis.
     */
    public function sendToUser(
        int $userId,
        string $title,
        string $body,
        string $url = '/'
    ): array {
        return $this->send(
            PushSubscription::where('user_id', $userId),
            $title,
            $body,
            $url
        );
    }

    /**
     * Notification à un rôle dans un établissement précis.
     */
    public function sendToRole(
        string $role,
        string $title,
        string $body,
        string $url = '/',
        ?int $ecoleId = null
    ): array {
        abort_unless($ecoleId !== null && $ecoleId > 0, 403);

        return $this->send(
            PushSubscription::whereHas('user', function ($query) use ($ecoleId, $role) {
                $query->where('ecole_id', $ecoleId)
                    ->whereHas('roles', function ($roleQuery) use ($role, $ecoleId) {
                        $roleQuery->where('name', $role)
                            ->where('team_id', $ecoleId);
                    });
            }),
            $title,
            $body,
            $url
        );
    }

    /**
     * Notification à tous les utilisateurs d'un établissement précis.
     */
    public function sendToAll(
        string $title,
        string $body,
        string $url = '/',
        ?int $ecoleId = null
    ): array {
        abort_unless($ecoleId !== null && $ecoleId > 0, 403);

        return $this->send(
            PushSubscription::whereHas('user', function ($query) use ($ecoleId) {
                $query->where('ecole_id', $ecoleId);
            }),
            $title,
            $body,
            $url
        );
    }

    protected function send(
        $query,
        string $title,
        string $body,
        string $url
    ): array {
        $webPush = $this->createWebPush();

        $url = str_starts_with($url, '/') && ! str_starts_with($url, '//')
            ? $url
            : '/';

        $payload = json_encode([
            'title' => $title,
            'body' => $body,
            'url' => $url,
            'tag' => 'edumanage-' . uniqid(),
        ], JSON_UNESCAPED_UNICODE);

        $result = [
            'total' => 0,
            'success' => 0,
            'failed' => 0,
            'expired' => 0,
        ];

        $query->chunkById(100, function ($subscriptions) use (
            $webPush,
            $payload,
            &$result
        ) {
            foreach ($subscriptions as $item) {
                $result['total']++;

                try {
                    $subscription = Subscription::create([
                        'endpoint' => $item->endpoint,
                        'publicKey' => $item->public_key,
                        'authToken' => $item->auth_token,
                        'contentEncoding' => $item->content_encoding,
                    ]);

                    $report = $webPush->sendOneNotification(
                        $subscription,
                        $payload
                    );

                    if ($report->isSuccess()) {
                        $result['success']++;
                    } elseif ($report->isSubscriptionExpired()) {
                        $item->delete();
                        $result['expired']++;
                    } else {
                        $result['failed']++;

                        Log::warning('Échec notification Push EduManage', [
                            'subscription_id' => $item->id,
                            'reason' => $report->getReason(),
                        ]);
                    }
                } catch (\Throwable $e) {
                    $result['failed']++;

                    Log::error('Erreur Web Push EduManage', [
                        'subscription_id' => $item->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        });

        return $result;
    }
}