<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Therapie;
use App\Repositories\EventRepository;
use Illuminate\Http\Request;
use App\Models\Yoga;
use Illuminate\Support\Carbon;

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

        $allEvents = Event::where('start', '>=', '2024-05-01 00:00:00')->where('discipline_type', 'yoga')->where('discipline_id', $yoga_class->id)->get();

        $therapies = Therapie::whereNull('desactivated_at')->where('auto_following_events', '>=', 1)->get()->shuffle();
        $events = EventRepository::generate_calendar($allEvents);

        if($nextEvent = Event::where('discipline_type', 'yoga')->where('discipline_id', $yoga_class->id)->where('end', '>=', now())->first()) {
            $nextDate = '- Prochaine séance : '. Carbon::parse($nextEvent->end)->since() .' (le '. Carbon::parse($nextEvent->end)->format('d/m/Y') .')';
        } else {
            $nextDate = '';
        }

        return view('yoga_classes.show', [
            'yoga_class' => $yoga_class,
            'yoga_classes' => Yoga::whereNull('desactivated_at')->get()->shuffle(),
            'therapies' => $therapies,
            'events' => $events,
            'event' => $event,
            'nextDate' => $nextDate,
        ]);

    }
}
