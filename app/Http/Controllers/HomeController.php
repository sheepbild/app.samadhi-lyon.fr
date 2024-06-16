<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\TherapieCategorie;
use App\Models\Therapie;
use App\Models\Yoga;
use App\Repositories\EventRepository;
use DateTime;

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
        $dt = new DateTime();
        $date = $dt->modify('-2 weeks')->format('Y-m-d H:i:s');
        $allEvents = Event::all()->where('start', '>=', $date)
            ->whereNotIn('discipline_type',['therapie','slot']);

        $events = EventRepository::generate_calendar($allEvents);

        return $events;
    }
}
