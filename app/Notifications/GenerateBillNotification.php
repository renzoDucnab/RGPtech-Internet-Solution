<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class GenerateBillNotification extends Notification
{
    use Queueable;

    public $dueDate;

    /**
     * Create a new notification instance.
     *
     * @return void
     */
    public function __construct($dueDate)
    {
        $this->dueDate = $dueDate;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @param  mixed  $notifiable
     * @return array
     */
    public function via($notifiable)
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     *
     * @param  mixed  $notifiable
     * @return \Illuminate\Notifications\Messages\MailMessage
     */
    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('Your Subject Here')
            ->line('The introduction to the notification.')
            ->line('Due Date: ' . $this->dueDate)
            ->action('Notification Action', url('/'))
            ->line('Thank you for using our application!');
    }

    public function shouldQueue($notifiable)
    {
        return false;
    }
}
