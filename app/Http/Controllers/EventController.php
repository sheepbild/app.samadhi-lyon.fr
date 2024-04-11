<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;

class EventController extends Controller
{
    public function index(){
        $all_events = Event::all();
        $events = [];

        foreach ($all_events as $event){
            if ($event->discipline){
                $events[] = [
                    'title' => $event->discipline->title,
                    'start' => $event->start,
                    'end' => $event->event
                ];
            }
        }
        return view('calendar', compact('events'));
    }
}
