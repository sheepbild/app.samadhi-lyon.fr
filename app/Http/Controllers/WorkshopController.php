<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Workshop;
use App\Repositories\EventRepository;

class WorkshopController extends Controller
{
    public function index()
    {
        session()->put('link', 'workshops');

        return view('workshops.index', [
            'workshops' => Workshop::whereNull('desactivated_at')->get()->shuffle(),
        ]);
    }

    public function show(Workshop $workshop)
    {
        session()->put('link', 'workshops');

        $event = $workshop->next_event->first();

        $allEvents = Event::where('start', '>=', '2024-01-01 00:00:00')->where('discipline_type', 'yoga')->where('discipline_id', $workshop->id)->get();

        $events = EventRepository::generate_calendar($allEvents);

        return view('workshops.show', [
            'workshop' => $workshop,
            'workshops' => Workshop::whereNull('desactivated_at')->get()->shuffle(),
            'event' => $event,
            'events' => $events,
        ]);
    }
}
