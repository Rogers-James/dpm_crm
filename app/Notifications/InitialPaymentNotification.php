<?php

namespace App\Notifications;

use App\Models\Order;
use App\Models\Payment;
use App\Models\Client;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InitialPaymentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public Payment $payment,
        public Order $order,
        public Client $client
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Your Payment Was Successful')
            ->view('emails.initial-payment', [
                'payment' => $this->payment,
                'order'   => $this->order,
                'client'  => $this->client,
            ]);
    }
}
