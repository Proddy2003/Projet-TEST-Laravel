<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class NouvelleCommandeNotification extends Notification
{
    use Queueable;

    private $commande;

    public function __construct($commande)
    {
        $this->commande = $commande;
    }

    // Canaux de notification
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    // Données enregistrées dans la table notifications
    public function toArray(object $notifiable): array
    {
        return [
            'message' => 'Nouvelle commande reçue',
            'commande_id' => $this->commande->id,
            'client' => $this->commande->client_nom,
            'telephone' => $this->commande->client_tel
        ];
    }
}
