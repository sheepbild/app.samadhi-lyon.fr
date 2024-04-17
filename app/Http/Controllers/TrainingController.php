<?php

namespace App\Http\Controllers;

use App\Models\Training;
use Illuminate\Http\Request;
use App\Models\Yoga;

class TrainingController extends Controller
{
    public function index()
    {
        session()->put('link', 'trainings');

        return view('trainings.index', [
            'trainings' => Training::whereNull('desactivated_at')->get()->shuffle(),
        ]);
    }

    public function show(Training $training)
    {
        session()->put('link', 'trainings');

        $event = $training->getNextEventAttribute()->first();

        return view('trainings.show', [
            'object' => $training,
            'objects' => Training::whereNull('desactivated_at')->get()->shuffle(),
            'event' => $event
        ]);

    }
}
