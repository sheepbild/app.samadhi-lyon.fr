<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Therapies;

class TherapiesController extends Controller
{
    public function show(Therapies $therapie)
    {
        $event = $therapie->events->first();

        return view('therapies.show', [
            'therapie' => $therapie,
            'therapies' => Therapies::whereNull('desactivated_at')->get()->shuffle(),
            'event' => $event
        ]);
    }
}
