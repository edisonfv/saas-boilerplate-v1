<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Invites a tenant user to set their password and join the workspace. The
 * link is built on the tenant domain while handling the request, so the
 * queued mail doesn't depend on the queue worker's URL root.
 */
class TenantUserInvited extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public string $link,
        public string $workspaceName,
        public ?string $inviterName = null,
    ) {}

    /**
     * @return list<string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject("Te invitaron a {$this->workspaceName}")
            ->greeting('¡Hola!')
            ->line($this->inviterName !== null
                ? "{$this->inviterName} te invitó al espacio de trabajo de {$this->workspaceName}."
                : "Te invitaron al espacio de trabajo de {$this->workspaceName}.")
            ->line('Crea tu contraseña para empezar. El enlace es válido durante 7 días.')
            ->action('Crear contraseña', $this->link);
    }
}
