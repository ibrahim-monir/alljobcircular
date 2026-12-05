<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmsSender
{
    public static function isConfigured(): bool
    {
        return filled(config('sms.api_key')) && filled(config('sms.sender_id'));
    }

    /** Send an SMS to a normalized Bangladeshi number (01XXXXXXXXX). */
    public function send(string $phone, string $message): bool
    {
        if (! self::isConfigured()) {
            Log::warning('SMS gateway is not configured; message not sent.', ['phone' => $phone]);

            return false;
        }

        try {
            $response = Http::timeout(15)->asForm()->post(config('sms.url'), [
                'api_key' => config('sms.api_key'),
                'type' => 'text',
                'number' => '88'.$phone,
                'senderid' => config('sms.sender_id'),
                'message' => $message,
            ]);
        } catch (\Throwable $e) {
            Log::error('SMS sending failed.', ['phone' => $phone, 'error' => $e->getMessage()]);

            return false;
        }

        $code = $response->json('response_code');
        $ok = $response->successful() && ($code === null || (int) $code === 202);
        if (! $ok) {
            Log::error('SMS gateway rejected the message.', ['phone' => $phone, 'status' => $response->status(), 'body' => mb_substr($response->body(), 0, 500)]);
        }

        return $ok;
    }
}
