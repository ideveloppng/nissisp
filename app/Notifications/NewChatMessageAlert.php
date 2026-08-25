<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use App\Channels\TermiiChannel; // <--- Import Custom Channel

class NewChatMessageAlert extends Notification
{
    use Queueable;

    public $sender;

    public function __construct(User $sender)
    {
        $this->sender = $sender;
    }

    public function via(object $notifiable): array
    {
        // Add TermiiChannel::class to the array
        return ['mail', 'database', TermiiChannel::class];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('URGENT: New Secure Message')
            ->greeting('Officer ' . $notifiable->service_number)
            ->line('New encrypted message from ' . $this->sender->name)
            ->action('Open Chat', route('chat.index'));
    }

    /**
     * Termii SMS Content
     */
    public function toTermii($notifiable)
    {
        return 'NIS SECURE CHAT: New message from ' . $this->sender->name . '. Login to Command Channel immediately to view before self-destruct.';
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'New Secure Message',
            'message' => 'From: ' . $this->sender->name,
            'action_url' => route('chat.index')
        ];
    }
}
