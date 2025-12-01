<?php

namespace App\Notifications\Channel;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\App;

class SmsChannel
{
    public function send($notifiable, $notification)
    {
        if (!method_exists($notification, 'toGhasedak')) {
            return;
        }

        $message = $notification->toGhasedak($notifiable);


        if (App::environment('local')) {
            Log::info('FAKE SMS (local): ' . $message['params']['code'] . ' to ' . $message['mobile']);
            session()->flash('message', 'کد تستی: ' . $message['params']['code']);
            return;
        }


        try {
            $response = Http::withHeaders([
                'apikey' => config('services.ghasedak.key'),
            ])->asForm()->post('https://api.ghasedak.me/v2/verification/send/pattern', [
                'receptor' => $message['mobile'],
                'template' => $message['template'],
                'type' => 1,
                'param1' => $message['params']['code'],
            ]);

            if ($response->failed()) {
                Log::error('Ghasedak API error: ' . $response->status() . ' | ' . $response->body());
            } else {
                Log::info('SMS sent successfully', $response->json());
            }

        } catch (\Exception $e) {
            Log::error('خطا در ارسال پیامک: ' . $e->getMessage());
        }
    }
}
