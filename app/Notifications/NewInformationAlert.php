<?php

namespace App\Notifications;

use App\Models\Document;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;
use App\Channels\TermiiChannel; 

class NewInformationAlert extends Notification implements ShouldQueue
{
    use Queueable;
    public $document;

    public function __construct(Document $document)
    {
        $this->document = $document;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database', TermiiChannel::class];
    }

    public function toMail(object $notifiable): MailMessage
    {
        // Signed link remains ONLY for external emails
        $secureUrl = URL::temporarySignedRoute('share.page', now()->addHours(24), ['id' => $this->document->id]);

        return (new MailMessage)
            ->subject('URGENT: New Classified Document')
            ->greeting('Attention Officer ' . $notifiable->service_number)
            ->line('New intelligence document uploaded: ' . $this->document->title)
            ->action('Access Brief', $secureUrl)
            ->line('Link expires in 24 hours.');
    }

    public function toTermii($notifiable)
    {
        return 'NIS ALERT: New Document "' . substr($this->document->title, 0, 15) . '..." uploaded. Login to portal immediately. Ref: ' . $notifiable->service_number;
    }

    public function toArray(object $notifiable): array
    {
        // FIX: For the internal dashboard notification, use the standard internal secure route.
        // This completely eliminates the 403 Invalid Signature error for logged-in users.
        return[
            'title' => 'New Classified Brief',
            'message' => "Ref: {$this->document->title}.",
            'action_url' => route('secure.view', $this->document->id)
        ];
    }
}