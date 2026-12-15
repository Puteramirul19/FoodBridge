<?php

namespace App\Notifications;

use App\Models\Rescue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RescueCancelledByShop extends Notification
{
    public function __construct(private Rescue $rescue) {}

    public function via(): array
    {
        return ['mail'];
    }

    public function toMail(): MailMessage
    {
        $details = ['food' => $this->rescue->listing->title, 'shop' => $this->rescue->listing->partner->name];

        return (new MailMessage)
            ->subject(__('mail.cancelled.subject', $details))
            ->greeting(__('mail.cancelled.greeting'))
            ->line(__('mail.cancelled.body', $details))
            ->action(__('mail.cancelled.action'), route('food.index'))
            ->salutation('FoodBridge');
    }
}
