<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Therapie;
use App\Models\Training;
use App\Models\Workshop;
use App\Models\Yoga;
use App\Repositories\EventRepository;
use Carbon\Carbon;
use DateTime;

class EventController extends Controller
{
    private $repo;

    public function __construct() {
        $this->repo = new EventRepository;
    }

    public function get_events() {
        $dt = new DateTime();
        if($start = request()->input('start')) {
            if($start < now()->format('Y-m-d')) {
                $start_dt = Carbon::now()->format('Y-m-d H:i:s');
            } else {
                $start_dt = Carbon::parse($start)->format('Y-m-d H:i:s');
            }
        } else {
            $start_dt = $dt->modify('-2 weeks')->format('Y-m-d H:i:s');
        }
        if($end = request()->input('end')) {
            if($end < now()->format('Y-m-d')) {
                $end_dt = Carbon::now()->format('Y-m-d H:i:s');
            } else {
                $end_dt = Carbon::parse($end)->format('Y-m-d H:i:s');
            }
        } else {
            $end_dt = $dt->modify('+3 months')->format('Y-m-d H:i:s');
        }
        if($company = request()->input('company')) {
            $yoga_samadhi = Yoga::where('company', $company)->get()->pluck('id')->toArray();
        } else {
            $yoga_samadhi = Yoga::where('company', 'samadhi')->get()->pluck('id')->toArray();
        }
        if(request()->discipline_type) {
            $allEvents = Event::where('start', '>=', $start_dt)
                ->where('start', '<=', $end_dt)
                ->where('discipline_type', request()->discipline_type)
                ->whereNull('cancelled_at');
        } else {
            $allEvents = Event::where('start', '>=', $start_dt)
                ->where('start', '<=', $end_dt)
                ->whereNotIn('discipline_type',['therapie','slot'])
                ->whereNull('cancelled_at');
        }
        if($discipline_id = request()->input('discipline_id')) {
            $allEvents = $allEvents->where('discipline_id', $discipline_id)->where('discipline_type', 'yoga');
        } else {
            $allEvents = $allEvents->whereIn('discipline_id', $yoga_samadhi)->where('discipline_type', 'yoga');
        }
        $allEvents = $allEvents->get();

        $events = EventRepository::generate_calendar($allEvents);

        return $events;
    }

    public function generate_slots(Event $event) {
        $slots = $this->repo->generateSlots($event);

        return $slots;
    }

    public function generate_cart(Event $event) {
        $slots = $this->repo->generateCart($event);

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
