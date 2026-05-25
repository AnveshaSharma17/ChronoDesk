<?php

namespace App\Jobs;

use App\Models\Reminder;
use App\Notifications\SendEventReminder;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessDueReminders implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function handle(): void
    {
        $reminders = Reminder::where('is_sent', false)
            ->where('remind_at', '<=', now())
            ->with('event.user')
            ->get();

        Log::info('Processing ' . $reminders->count() . ' due reminders');

        foreach ($reminders as $reminder) {
            try {
                $user = $reminder->event->user;
                $user->notify(new SendEventReminder($reminder->event));
                $reminder->update(['is_sent' => true]);
                Log::info('Reminder sent for event: ' . $reminder->event->title);
            } catch (\Exception $e) {
                Log::error('Reminder failed: ' . $e->getMessage());
            }
        }
    }
}
