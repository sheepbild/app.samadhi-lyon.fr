<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Therapie;
use App\Models\Training;
use App\Models\Workshop;
use App\Models\Yoga;
use App\Repositories\EventRepository;

class EventController extends Controller
{
    private $repo;

    public function __construct() {
        $this->repo = new EventRepository;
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
