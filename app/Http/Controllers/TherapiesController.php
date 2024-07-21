<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Therapie;
use App\Repositories\EventRepository;
use Exception;

class TherapiesController extends Controller
{
    public function index(Therapie $therapie)
    {
        session()->put('link', 'therapies');

        return view('therapies.index', [
            'therapies' => Therapie::whereNull('desactivated_at')->get()->shuffle(),
        ]);
    }

    public function show(Therapie $therapie)
    {
        if($therapie->desactivated_at) {
            throw new Exception('Cette thérapie est désactivée !');
        }
        session()->put('link', 'therapies');

        $event = $therapie->getNextEventAttribute()->first();

        $allEvents = Event::where('start', '>=', '2024-01-01 00:00:00')->whereIn('discipline_type', ['slot', 'therapie'])->where('user_id', $therapie->prof_id)->get();

        $events = EventRepository::generate_calendar($allEvents);
        return view('therapies.show', [
            'therapie' => $therapie,
            'therapies' => Therapie::whereNull('desactivated_at')->get()->shuffle(),
            'event' => $event,
            'events' => $events
        ]);
    }

    public function get_events(Therapie $therapie) {
        $allEvents = Event::where('start', '>=', '2024-01-01 00:00:00')->whereIn('discipline_type', ['slot', 'therapie'])->where('user_id', $therapie->prof_id)->get();

        $events = EventRepository::generate_calendar($allEvents);

        return $events;
    }
}
