<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Therapie;

class TherapiesController extends Controller
{
    public function index(Therapie $therapie)
    {
        session()->put('link', 'therapies');

        return view('therapies.index', [
            'therapies' => Therapie::whereNull('desactivated_at')->get()->shuffle(),
        ]);
    }

    public function show(Therapie $therapie)
    {
        session()->put('link', 'therapies');

        $event = $therapie->getNextEventAttribute()->first();

        return view('therapies.show', [
            'therapie' => $therapie,
            'therapies' => Therapie::whereNull('desactivated_at')->get()->shuffle(),
            'event' => $event
        ]);
    }
}
