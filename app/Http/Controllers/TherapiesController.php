<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Therapie;

class TherapiesController extends Controller
{
    public function show(Therapie $therapie)
    {
        $event = $therapie->getNextEventAttribute()->first();

        return view('therapies.show', [
            'therapie' => $therapie,
            'therapies' => Therapie::whereNull('desactivated_at')->get()->shuffle(),
            'event' => $event
        ]);
    }
}
