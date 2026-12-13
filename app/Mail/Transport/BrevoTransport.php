<?php

namespace App\Mail\Transport;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mime\Email;

class BrevoTransport extends AbstractTransport
{
    public function __construct(
        private readonly string $apiKey
    ) {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = $message->getOriginalMessage();

        if (! $email instanceof Email) {
            throw new TransportException('Message email incompatible.');
        }

        $sender = $email->getFrom()[0] ?? null;

        if (! $sender) {
            throw new TransportException('Expediteur non configure.');
        }

        $formatAddress = static function ($address): array {
            return [
                'email' => $address->getAddress(),
                'name' => $address->getName() ?: $address->getAddress(),
            ];
        };

        $payload = [
            'sender' => $formatAddress($sender),
            'to' => array_map($formatAddress, $email->getTo()),
            'subject' => $email->getSubject() ?: 'EduManage',
        ];

        if ($email->getHtmlBody() !== null) {
            $payload['htmlContent'] = $email->getHtmlBody();
        }

        if ($email->getTextBody() !== null) {
            $payload['textContent'] = $email->getTextBody();
        }

        if ($email->getCc()) {
            $payload['cc'] = array_map($formatAddress, $email->getCc());
        }

        if ($email->getBcc()) {
            $payload['bcc'] = array_map($formatAddress, $email->getBcc());
        }

        if ($email->getReplyTo()) {
            $payload['replyTo'] = $formatAddress($email->getReplyTo()[0]);
        }

        if ($email->getAttachments()) {
            throw new TransportException(
                'Les pieces jointes ne sont pas encore prises en charge.'
            );
        }

        try {
            $response = Http::withHeaders([
                'api-key' => $this->apiKey,
                'accept' => 'application/json',
            ])
                ->asJson()
                ->connectTimeout(10)
                ->timeout(20)
                ->post(
                    'https://api.brevo.com/v3/smtp/email',
                    $payload
                );
        } catch (\Throwable $exception) {
            throw new TransportException(
                'Connexion au service Brevo impossible.'
            );
        }

        if (! $response->successful()) {
            throw new TransportException(
                'Brevo a refuse le message. HTTP '.$response->status()
            );
        }

        if ($response->json('messageId')) {
            $message->setMessageId($response->json('messageId'));
        }
    }

    public function __toString(): string
    {
        return 'brevo';
    }
}