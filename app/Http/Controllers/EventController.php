<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Therapie;
use App\Models\Training;
use App\Models\Workshop;
use App\Models\Yoga;
use App\Repositories\EventRepository;
use DateTime;

class EventController extends Controller
{
    private $repo;

    public function __construct() {
        $this->repo = new EventRepository;
    }

    public function get_events() {
        $dt = new DateTime();
        $date = $dt->modify('-2 weeks')->format('Y-m-d H:i:s');
        $date1 = $dt->modify('+3 months')->format('Y-m-d H:i:s');
        $yoga_samadhi = Yoga::where('company', 'samadhi')->get()->pluck('id')->toArray();
        $allEvents = Event::where('start', '>=', $date)
            ->where('start', '<=', $date1)
            ->whereNotIn('discipline_type',['therapie','slot'])
            ->whereNull('cancelled_at');
        if($discipline_id = request()->input('discipline_id')) {
            $allEvents = $allEvents->where('discipline_id', $discipline_id)->where('discipline_type', 'yoga');
        } else {
            $allEvents = $allEvents->whereIn('discipline_id', $yoga_samadhi);
        }
        $allEvents = $allEvents->get();

        $events = EventRepository::generate_calendar($allEvents);

        return $events;
    }

    public function generate_slots($event_id) {
        $slots = $this->repo->generateSlots($event_id);

        return $slots;
    }

    public function index(Workshop $workshop, Yoga $yoga_class, Training $training, Therapie $therapie){
        if ($yoga_class){
            $discipline = $yoga_class;
        } else if ($workshop){
            $discipline = $workshop;
        } else if ($training){
            $discipline = $training;
        } else if ($therapie){
            $discipline = $therapie;
        } else{
            return back();
        }
        return view('calendar', [
            'discipline' => $discipline
        ]);
    }

    public function show(Event $event){
        session()->put('link', 'events');

        return view('events.show', [
            'event' => $event
        ]);
    }
}
