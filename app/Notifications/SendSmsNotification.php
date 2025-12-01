<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Notifications\Channel\SmsChannel;

class SendSmsNotification extends Notification
{
    use Queueable;

    public function __construct(public string $otpCode) {}

    public function via($notifiable)
    {
        return [SmsChannel::class];
    }

    public function toGhasedak($notifiable)
    {
        return [
            'mobile'   => $notifiable->mobile,
            'template' => 'Ghasedak',
            'params'   => ['code' => $this->otpCode],
        ];
    }
}
