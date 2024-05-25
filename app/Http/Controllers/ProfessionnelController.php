<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Yoga;

class ProfessionnelController extends Controller
{
    public function show(User $user)
    {
        session()->put('link', 'yoga_classes');

        $event = $user->getNextEventAttribute()->first();
        return view('professionnels.show', [
            'yoga_class' => $user,
            'yoga_classes' => User::whereNull('desactivated_at')->get()->shuffle(),
            'event' => $event
        ]);

    }
}
