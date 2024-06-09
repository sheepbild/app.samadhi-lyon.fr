<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Therapie;
use App\Repositories\EventRepository;

class TherapiesController extends Controller
{
    public function index(Therapie $therapie)
    {

        session()->put('link', 'therapies');

        return view('therapies.index', [
            'therapies' => Therapie::whereNull('desactivated_at')->get()->shuffle(),
        ]);
    }

    //Show
    public function show(Therapie $therapie)
    {
        session()->put('link', 'therapies');
        $event = $therapie->getNextEventAttribute()->first();
        $allEvents = Event::where('start', '>=', '2024-01-01 00:00:00')->where('discipline_type', 'therapie')->where('discipline_id', $therapie->id)->get();
        $events = EventRepository::generate_calendar($allEvents);

        $has_subscription = $therapie->prof->has_therapist_subscription;

        return view('therapies.show', [
            'therapie' => $therapie,
            'has_subscription' => $has_subscription,
            'therapies' => Therapie::whereNull('desactivated_at')->get()->shuffle(),
            'event' => $event,
            'events' => $allEvents
        ]);
    }
}
