<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SendEventReminder extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Event $event) {}

    public function via($notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Reminder: ' . $this->event->title)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('You have an upcoming event: ' . $this->event->title)
            ->line('Scheduled at: ' . $this->event->start_datetime->format('D, M j Y \a\t g:i A'))
            ->when($this->event->location, fn($m) => $m->line('Location: ' . $this->event->location))
            ->action('View Calendar', url('/calendar'))
            ->line('Thank you for using ChronoDesk!');
    }

    public function toDatabase($notifiable): array
    {
        return [
            'event_id'    => $this->event->id,
            'event_title' => $this->event->title,
            'start_time'  => $this->event->start_datetime->format('M j, Y g:i A'),
            'location'    => $this->event->location,
            'message'     => 'Reminder: ' . $this->event->title . ' starts at ' . $this->event->start_datetime->format('g:i A'),
        ];
    }

    public function toArray($notifiable): array
    {
        return $this->toDatabase($notifiable);
    }
}
