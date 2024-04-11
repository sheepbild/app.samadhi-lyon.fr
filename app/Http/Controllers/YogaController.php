<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Yoga;
class YogaController extends Controller
{

    public function show(Yoga $yoga_class)
    {
        $event = $yoga_class->getNextEventAttribute()->first();
//        dd($event);
        return view('yoga_classes.show', [
            'yoga_class' => $yoga_class,
            'yoga_classes' => Yoga::whereNull('desactivated_at')->get()->shuffle(),
            'event' => $event
        ]);

    }
}
