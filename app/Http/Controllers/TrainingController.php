<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Training;
use Illuminate\Http\Request;
use App\Models\Yoga;
use Illuminate\Support\Carbon;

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

        if($nextEvent = Event::where('discipline_type', 'yoga')->where('discipline_id', $training->id)->where('end', '>=', now())->first()) {
            $nextDate = '- Prochaine séance : '. Carbon::parse($nextEvent->end)->since() .' (le '. Carbon::parse($nextEvent->end)->format('d/m/Y') .')';
        } else {
            $nextDate = '';
        }

        return view('trainings.show', [
            'object' => $training,
            'objects' => Training::whereNull('desactivated_at')->get()->shuffle(),
            'event' => $event,
            'nextDate' => $nextDate
        ]);

    }
}
