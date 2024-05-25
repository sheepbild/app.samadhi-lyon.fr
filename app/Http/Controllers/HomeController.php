<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\TherapieCategorie;
use App\Models\Therapie;
use App\Models\Yoga;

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
        $events = [];
        foreach ($allEvents as $event){
            $places = $event->participants_max-$event->participants;
            $is_active = !($event->start < now()->format('Y-m-d h:i:s') || auth()->user()->allCarts->pluck('event_id')->contains($event->id) || $places < 1);
            $is_grey = !($event->start < now()->format('Y-m-d h:i:s') || $places < 1);
            $bg_color = $is_grey ? optional($event->discipline)->color : optional($event->discipline)->light_color;
            $events[] = [
                'id' => $event->id,
                'title' => optional($event->discipline)->title,
                'discipline_type' => $event->discipline_type,
                'start' => $event->start,
                'start_datetime' => $event->start,
                'end' => $event->end,
                'end_datetime' => $event->end,
                'participants_max' => $event->participants_max,
                'participants' => $event->participants,
                'places' => $places,
                'start_time' => $event->start_time,
                'end_time' => $event->end_time,
                'display' => 'block',
                'is_active' => $is_active,
                'text_color' => optional($event->discipline)->text_color,
                'borderColor' => $bg_color,
                'backgroundColor' => $bg_color
            ];
        }
        return $events;
    }
}
