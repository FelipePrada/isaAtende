<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class TicketRegisteredNotification extends Notification {
    use Queueable;

    protected $event;
    protected $ticketCode;

    public function __construct($event, $ticketCode) {
        $this->event = $event;
        $this->ticketCode = $ticketCode;
    }

    public function via($notifiable) {
        return ['mail'];
    }

    public function toMail($notifiable) {
        $mapLink = 'https://www.google.com/maps/search/?api=1&query=' . urlencode($this->event->location);

        return (new MailMessage)
            ->subject('Confirmação de Inscrição no Evento')
            ->greeting('Olá, ' . $notifiable->name . '!')
            ->line('Você se registrou no evento **' . $this->event->name . '**.')
            ->line('Local: [' . $this->event->location . '](' . $mapLink . ')')
            ->line('Data: ' . \Carbon\Carbon::parse($this->event->event_date)->format('d/m/Y'))
            ->line('Este é o seu código de ingresso: ')
            ->action($this->ticketCode, '')
            ->line('Apresente este código na entrada do evento.')
            ->salutation('Atenciosamente, Cafezinho Arqclub');
    }
}
