<?php

namespace App\Notifications;

use App\Models\Document;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Facades\URL;
use App\Channels\TermiiChannel;

class DocumentSharedAlert extends Notification implements ShouldQueue
{
    use Queueable;
    
    public $document;
    public $sharer;

    public function __construct(Document $document, User $sharer)
    {
        $this->document = $document;
        $this->sharer = $sharer; 
    }

    public function via(object $notifiable): array
    {
        return['mail', 'database', TermiiChannel::class];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $secureUrl = URL::temporarySignedRoute('share.page', now()->addHours(24), ['id' => $this->document->id]);
        $sharerTitle = $this->sharer->role === 'cg' ? 'The Comptroller General' : $this->sharer->name;

        return (new MailMessage)
            ->subject('URGENT: Classified Document Forwarded')
            ->greeting('Attention Officer ' . $notifiable->service_number)
            ->line('A classified intelligence document has been forwarded to you by ' . $sharerTitle . ' (' . strtoupper($this->sharer->role) . ').')
            ->line('**Title:** ' . $this->document->title)
            ->action('Access Document', $secureUrl)
            ->line('Security Warning: This access link expires in 24 hours.');
    }

    public function toTermii($notifiable)
    {
        $sharerName = explode(' ', $this->sharer->name)[0];
        return 'NIS ALERT: Document forwarded to you by ' . strtoupper($this->sharer->role) . ' ' . $sharerName . '. Login to portal to view. Ref: ' . $notifiable->service_number;
    }

    public function toArray(object $notifiable): array
    {
        // FIX: Replaced signed route with internal secure route
        return[
            'title' => 'Document Forwarded',
            'message' => "Shared by: " . ($this->sharer->role === 'cg' ? 'CG' : $this->sharer->name),
            'action_url' => route('secure.view', $this->document->id)
        ];
    }
}