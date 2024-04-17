<?php

namespace App\Http\Controllers;

use App\Models\Workshop;

class WorkshopController extends Controller
{
    public function index()
    {
        session()->put('link', 'workshops');

        return view('workshops.index', [
            'workshops' => Workshop::whereNull('desactivated_at')->get()->shuffle(),
        ]);
    }

    public function show(Workshop $workshop)
    {
        session()->put('link', 'workshops');

        $event = $workshop->next_event->first();

        return view('workshops.show', [
            'workshop' => $workshop,
            'workshops' => Workshop::whereNull('desactivated_at')->get()->shuffle(),
            'event' => $event
        ]);
    }
}
