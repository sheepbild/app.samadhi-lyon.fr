<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Training;
use App\Models\Workshop;
use App\Models\Yoga;

class EventController extends Controller
{
    public function index(Workshop $workshop, Yoga $yoga_class, Training $training){
        if ($yoga_class){
            $discipline = $yoga_class;
        } else if ($workshop){
            $discipline = $workshop;
        } else if ($training){
            $discipline = $training;
        } else{
            return back();
        }
        return view('calendar', [
           'discipline' => $discipline
        ]);
    }
}
