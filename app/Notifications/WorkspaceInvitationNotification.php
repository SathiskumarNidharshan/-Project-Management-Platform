<?php

namespace App\Notifications;

use App\Models\WorkspaceInvitation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class WorkspaceInvitationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public WorkspaceInvitation $invitation)
    {
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $url = url("/invitations/{$this->invitation->token}");

        return (new MailMessage)
            ->subject('You have been invited to a workspace')
            ->greeting('Hello!')
            ->line("You've been invited to join {$this->invitation->workspace->name}.")
            ->action('Accept Invitation', $url)
            ->line('This link will expire in 7 days.');
    }
}

