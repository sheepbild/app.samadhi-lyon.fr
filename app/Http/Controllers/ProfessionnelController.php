<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Therapie;
use App\Models\User;
use App\Models\Yoga;

class ProfessionnelController extends Controller
{
    public function show(User $user)
    {
        session()->put('link', 'yoga_classes');

        $yogas = Yoga::whereNull('desactivated_at')->where('prof_id', $user->id)->get()->shuffle();
        $therapies = Therapie::whereNull('desactivated_at')->where('prof_id', $user->id)->get()->shuffle();
        $disciplines = $therapies->merge($yogas);
        //$event = $user->getNextEventAttribute()->first();
        return view('professionnels.show', [
            'user' => $user,
            'yoga_classes' => $disciplines,
            //'event' => $event
        ]);

    }
}
