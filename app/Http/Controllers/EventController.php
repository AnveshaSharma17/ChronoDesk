<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Models\Category;
use App\Models\Event;
use App\Models\Reminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index(Request $request)
    {
        if ($request->expectsJson()) {
            $events = Auth::user()->events()
                ->with(['categories', 'reminders'])
                ->when($request->filled('start'), fn($q) => $q->where('end_datetime', '>=', $request->start))
                ->when($request->filled('end'), fn($q) => $q->where('start_datetime', '<=', $request->end))
                ->get()
                ->map(fn($e) => [
                    'id'      => $e->id,
                    'title'   => $e->title,
                    'start'   => $e->start_datetime->toIso8601String(),
                    'end'     => $e->end_datetime->toIso8601String(),
                    'color'   => $e->color,
                    'allDay'  => (bool) $e->is_all_day,
                    'extendedProps' => [
                        'description' => $e->description,
                        'location'    => $e->location,
                        'recurrence'  => $e->recurrence,
                        'categories'  => $e->categories->map(fn($c) => ['id' => $c->id, 'name' => $c->name, 'color' => $c->color]),
                        'reminders'   => $e->reminders->map(fn($r) => [
                            'id'        => $r->id,
                            'remind_at' => $r->remind_at?->format('Y-m-d\TH:i'),
                            'method'    => $r->method,
                        ]),
                    ],
                ]);

            return response()->json($events);
        }

        $query = Auth::user()->events()->with(['categories', 'reminders']);

        if ($request->filled('category')) {
            $query->whereHas('categories', fn($q) => $q->where('categories.id', $request->category));
        }

        if ($request->filled('date_from')) {
            $query->where('start_datetime', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->where('end_datetime', '<=', $request->date_to . ' 23:59:59');
        }

        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%")
                  ->orWhere('location', 'like', "%{$q}%");
            });
        }

        $events = $query->orderBy('start_datetime')->paginate(15)->withQueryString();
        $categories = Auth::user()->categories;

        return view('events.index', compact('events', 'categories'));
    }

    public function search(Request $request)
    {
        $q = $request->get('q');

        if (!$q || strlen($q) < 2) {
            return response()->json([]);
        }

        $events = Auth::user()->events()
            ->with('categories')
            ->where(function ($w) use ($q) {
                $w->where('title', 'like', "%{$q}%")
                  ->orWhere('description', 'like', "%{$q}%")
                  ->orWhere('location', 'like', "%{$q}%");
            })
            ->orderBy('start_datetime')
            ->take(8)
            ->get();

        return response()->json($events);
    }

    public function export(Request $request)
    {
        $events = Auth::user()->events()
            ->where('start_datetime', '>=', now()->subMonth())
            ->orderBy('start_datetime')
            ->get();

        $ics = "BEGIN:VCALENDAR\r\n";
        $ics .= "VERSION:2.0\r\n";
        $ics .= "PRODID:-//ChronoDesk//Events//EN\r\n";
        $ics .= "CALSCALE:GREGORIAN\r\n";

        foreach ($events as $event) {
            $start = \Carbon\Carbon::parse($event->start_datetime)->format('Ymd\THis');
            $end = \Carbon\Carbon::parse($event->end_datetime)->format('Ymd\THis');
            $uid = $event->id . '@chronodesk';
            $desc = str_replace(["\r\n", "\n", "\r"], "\\n", $event->description ?? '');
            $loc = str_replace(["\r\n", "\n", "\r"], "\\n", $event->location ?? '');

            $ics .= "BEGIN:VEVENT\r\n";
            $ics .= "UID:{$uid}\r\n";
            $ics .= "DTSTART:{$start}\r\n";
            $ics .= "DTEND:{$end}\r\n";
            $ics .= "SUMMARY:{$event->title}\r\n";
            if ($desc) $ics .= "DESCRIPTION:{$desc}\r\n";
            if ($loc) $ics .= "LOCATION:{$loc}\r\n";
            $ics .= "END:VEVENT\r\n";
        }

        $ics .= "END:VCALENDAR\r\n";

        return response($ics, 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="chronodesk-events.ics"',
        ]);
    }

    public function store(StoreEventRequest $request)
    {
        try {
            $event = auth()->user()->events()->create([
                'title'          => $request->title,
                'description'    => $request->description,
                'start_datetime' => $request->start_datetime,
                'end_datetime'   => $request->end_datetime,
                'color'          => $request->color ?? '#3B82F6',
                'is_all_day'     => $request->boolean('is_all_day'),
                'location'       => $request->location,
                'recurrence'     => $request->recurrence ?? 'none',
            ]);

            if ($request->filled('categories')) {
                $event->categories()->sync($request->categories);
            }

            if ($request->filled('reminders')) {
                foreach ($request->reminders as $reminder) {
                    if (!empty($reminder['remind_at'])) {
                        $event->reminders()->create([
                            'remind_at' => $reminder['remind_at'],
                            'method'    => $reminder['method'] ?? 'in_app',
                            'is_sent'   => false,
                        ]);
                    }
                }
            }

            return response()->json([
                'success' => true,
                'event'   => $event->load('categories', 'reminders')
            ], 201);

        } catch (\Exception $e) {
            \Log::error('Event store error: ' . $e->getMessage());
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function show(Event $event)
    {
        if ($event->user_id !== Auth::id()) {
            abort(403);
        }

        $event->load(['categories', 'reminders']);

        return response()->json($event);
    }

    public function update(UpdateEventRequest $request, Event $event)
    {
        if ($event->user_id !== Auth::id()) {
            abort(403);
        }

        $event->update([
            'title'          => $request->title,
            'description'    => $request->description,
            'start_datetime' => $request->start_datetime,
            'end_datetime'   => $request->end_datetime,
            'color'          => $request->color ?? $event->color,
            'is_all_day'     => $request->boolean('is_all_day'),
            'location'       => $request->location,
            'recurrence'     => $request->recurrence ?? 'none',
        ]);

        if ($request->has('categories')) {
            $event->categories()->sync($request->categories ?? []);
        }

        if ($request->has('reminders')) {
            $event->reminders()->delete();
            foreach ($request->reminders ?? [] as $reminder) {
                if (!empty($reminder['remind_at'])) {
                    $event->reminders()->create([
                        'remind_at' => $reminder['remind_at'],
                        'method'    => $reminder['method'] ?? 'in_app',
                        'is_sent'   => false,
                    ]);
                }
            }
        }

        return response()->json([
            'success' => true,
            'event'   => $event->load('categories', 'reminders'),
        ]);
    }

    public function destroy(Event $event)
    {
        if ($event->user_id !== Auth::id()) {
            abort(403);
        }

        $event->delete();

        return response()->json(null, 204);
    }
}
