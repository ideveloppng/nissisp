<?php

namespace App\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class SmartSMSChannel
{
    public function send($notifiable, Notification $notification)
    {
        if (!method_exists($notification, 'toSmartSMS')) {
            return;
        }

        $message = $notification->toSmartSMS($notifiable);
        $to = $notifiable->routeNotificationForSmartSMS($notification);

        if (!$to) return;

        try {
            // SmartSMSSolutions API Endpoint
            $response = Http::get('https://smartsmssolutions.com/api/json.php', [
                'token' => env('SMARTSMS_API_KEY'),
                'sender' => 'Info', // You can usually use 'Info', 'Test', or your name immediately
                'to' => $to,
                'message' => $message,
                'type' => 0, // 0 = Plain Text
                'routing' => 3, // 3 = Auto-Route (Best for delivery)
            ]);

            // Log response for debugging
            if ($response->successful()) {
                Log::info('SmartSMS Sent: ' . $response->body());
            } else {
                Log::error('SmartSMS Failed: ' . $response->body());
            }

        } catch (\Exception $e) {
            Log::error('SmartSMS Error: ' . $e->getMessage());
        }
    }
}
