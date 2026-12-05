<?php

namespace App\Notifications;

use Illuminate\Notifications\Notification;

/** Alerte affichée dans l'application. La clé évite de répéter une alerte non lue. */
class Alerte extends Notification
{
    public function __construct(
        public readonly string $cle,
        public readonly string $message,
        public readonly string $lien,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return ['cle' => $this->cle, 'message' => $this->message, 'lien' => $this->lien];
    }
}
