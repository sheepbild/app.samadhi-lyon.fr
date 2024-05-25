<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Repositories\EventRepository;
use Illuminate\Http\Request;
use App\Models\Yoga;
class YogaController extends Controller
{
    public function index()
    {
        session()->put('link', 'yoga_classes');

        return view('yoga_classes.index', [
            'yogas' => Yoga::whereNull('desactivated_at')->get()->shuffle(),
        ]);
    }

    public function show(Yoga $yoga_class)
    {
        session()->put('link', 'yoga_classes');

        $event = $yoga_class->getNextEventAttribute()->first();

        $allEvents = Event::where('start', '>=', '2024-01-01 00:00:00')->where('discipline_type', 'yoga')->where('discipline_id', $yoga_class->id)->get();

        $events = EventRepository::generate_calendar($allEvents);

        return view('yoga_classes.show', [
            'yoga_class' => $yoga_class,
            'yoga_classes' => Yoga::whereNull('desactivated_at')->get()->shuffle(),
            'events' => $events,
            'event' => $event
        ]);

    }
}
