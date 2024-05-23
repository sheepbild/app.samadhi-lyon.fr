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
            switch ($event->discipline_type){
                case "yoga":
                    if (!$event->yoga) break;
                    $title = $event->yoga->title;
                    break;
                case "workshop":
                    if ($event->workshop) break;
                    $title = $event->workshop->title;
                    break;
                case "training":
                    if ($event->training) break;
                    $title = $event->training->title;
                    break;
            }
            if (!$title) continue;
            $events[] = [
                'id' => $event->id,
                'title' => $title,
                'discipline_type' => $event->discipline_type,
                'start' => $event->start,
                'start_datetime' => $event->start,
                'end' => $event->end,
                'end_datetime' => $event->end,
                'participants_max' => $event->participants_max,
                'participants' => $event->participants,
                'start_time' => $event->start_time,
                'end_time' => $event->end_time,
                'backgroundColor' => $event->color
            ];
        }
        return $events;
    }
}
