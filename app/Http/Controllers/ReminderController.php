<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReminderController extends Controller
{
    public function store(Request $request, Event $event)
    {
        if ($event->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'remind_at' => 'required|date',
            'method' => 'required|in:email,in_app',
        ]);

        $reminder = $event->reminders()->create($validated);

        return response()->json($reminder, 201);
    }

    public function destroy(Reminder $reminder)
    {
        $event = $reminder->event;

        if ($event->user_id !== Auth::id()) {
            abort(403);
        }

        $reminder->delete();

        return response()->json(null, 204);
    }
}
