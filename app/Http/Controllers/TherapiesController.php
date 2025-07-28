<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Therapie;
use App\Models\TherapieCategorie;
use App\Repositories\EventRepository;
use Exception;
use Illuminate\Support\Carbon;

class TherapiesController extends Controller
{
    public function index($type)
    {
        session()->put('link', 'therapies');

        if($type == 'therapy') {
            $cats = TherapieCategorie::where('id', '<>', 5)->get();
        } elseif($type == 'massage') {
            $cats = TherapieCategorie::where('id', 5)->get();
        } else {
            abort(403);
        }

        return view('therapies.index', [
            'cats' => $cats,
        ]);
    }

    public function show(Therapie $therapie)
    {
        if($therapie->desactivated_at) {
            \Sentry\captureMessage("Cette thérapie est désactivée ! ". optional(auth()->user())->name);
            return redirect()->back()->with('error', 'Cette thérapie est désactivée.');
        }
        session()->put('link', 'therapies');

        $event = $therapie->getNextEventAttribute()->first();

        $allEvents = Event::where('start', '>=', '2024-01-01 00:00:00')->whereIn('discipline_type', ['slot', 'therapie'])->where('user_id', $therapie->prof_id)->get();

        if($nextEvent = Event::where('discipline_type', 'slot')->where('user_id', $therapie->prof_id)->where('end', '>=', now())->first()) {
            $nextDate = '- Prochaine séance : '. Carbon::parse($nextEvent->end)->since() .' (le '. Carbon::parse($nextEvent->end)->format('d/m/Y') .')';
        } else {
            $nextDate = '';
        }

        $events = EventRepository::generate_calendar($allEvents);
        return view('therapies.show', [
            'therapie' => $therapie,
            'therapies' => Therapie::whereNull('desactivated_at')->get()->shuffle(),
            'event' => $event,
            'events' => $events,
            'nextDate' => $nextDate,
        ]);
    }

    public function get_events(Therapie $therapie) {
        $allEvents = Event::where('start', '>=', '2024-01-01 00:00:00')->whereIn('discipline_type', ['slot', 'therapie'])->where('user_id', $therapie->prof_id)->get();

        $events = EventRepository::generate_calendar($allEvents);

        return $events;
    }
}
