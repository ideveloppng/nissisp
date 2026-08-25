<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TermiiChannel
{
    public function send($notifiable, Notification $notification)
    {
        if (!method_exists($notification, 'toTermii')) {
            return;
        }

        $message = $notification->toTermii($notifiable);
        $to = $notifiable->routeNotificationForTermii($notification);

        if (!$to) return;

        try {
            $payload =[
                'to' => $to,
                'from' => env('TERMII_SENDER_ID', 'N-Alert'), // Fetches from live .env
                'sms' => $message,
                'type' => 'plain',
                'channel' => 'generic',
                'api_key' => env('TERMII_API_KEY'), // Fetches from live .env
            ];

            // V3 Termii Endpoint
            $response = Http::post('https://v3.api.termii.com/api/sms/send', $payload);

            if (!$response->successful()) {
                Log::error('SMS Failed to Send: ' . $response->body());
            }

        } catch (\Exception $e) {
            Log::error('SMS Connection Error: ' . $e->getMessage());
        }
    }
}
