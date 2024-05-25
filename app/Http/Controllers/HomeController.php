<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\TherapieCategorie;
use App\Models\Therapie;
use App\Models\Yoga;
use App\Repositories\EventRepository;

class HomeController extends Controller
{
    public function index()
    {
        session()->put('link', 'home');

        $events = $this->loadEvents();
        return view('index', [
            'yoga_classes' => Yoga::whereNull('desactivated_at')->get()->shuffle(),
            'therapies' => Therapie::whereNull('desactivated_at')->get()->shuffle(),
            'categories' => TherapieCategorie::all(),
            'events' => $events
        ]);
    }

    public function about()
    {
        session()->put('link', 'about');

        return view('about');
    }

    public function loadEvents(){
        $allEvents = Event::all()->where('start', '>=', '2024-01-01 00:00:00');

        $events = EventRepository::generate_calendar($allEvents);

        return $events;
    }
}
