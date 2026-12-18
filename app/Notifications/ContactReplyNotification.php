<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ContactReplyNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected $contact;
    protected $subject;
    protected $message;

    /**
     * Create a new notification instance.
     */
    public function __construct($contact, $subject, $message)
    {
        $this->contact = $contact;
        $this->subject = $subject;
        $this->message = $message;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject($this->subject)
            ->greeting('Hello ' . $this->contact->name . '!')
            ->line('You have received a reply from our support team:')
            ->line('Your query: ' . $this->contact->message)
            ->line('Reply: ' . $this->message)
            ->line('Thank you for reaching out to us!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
