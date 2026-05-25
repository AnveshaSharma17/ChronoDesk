<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __invoke(Request $request)
    {
        $user = Auth::user();
        $now = now();

        $todayEvents = $user->events()
            ->whereDate('start_datetime', $now->toDateString())
            ->orderBy('start_datetime')
            ->with('categories')
            ->get();

        $upcomingWeek = $user->events()
            ->whereBetween('start_datetime', [$now, $now->copy()->addDays(7)->endOfDay()])
            ->orderBy('start_datetime')
            ->with('categories')
            ->get();

        $monthCount = $user->events()
            ->whereYear('start_datetime', $now->year)
            ->whereMonth('start_datetime', $now->month)
            ->count();

        $nextReminder = Reminder::whereHas('event', fn($q) => $q->where('user_id', $user->id))
            ->where('is_sent', false)
            ->where('remind_at', '>=', $now)
            ->with('event')
            ->orderBy('remind_at')
            ->first();

        $pendingReminders = Reminder::whereHas('event', fn($q) => $q->where('user_id', $user->id))
            ->where('is_sent', false)
            ->where('remind_at', '<=', $now->addMinutes(5))
            ->count();

        return view('dashboard', [
            'todayEvents'      => $todayEvents,
            'upcomingWeek'     => $upcomingWeek,
            'monthCount'       => $monthCount,
            'nextReminder'     => $nextReminder,
            'pendingReminders' => $pendingReminders,
        ]);
    }
}
