<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Yoga;
class YogaController extends Controller
{
    public function index()
    {
        session()->put('link', 'yoga_classes');

        return view('yoga_classes.index', [
            'yogas' => Yoga::whereNull('desactivated_at')->get()->shuffle(),
        ]);
    }

    public function show(Yoga $yoga_class)
    {
        session()->put('link', 'yoga_classes');

        $event = $yoga_class->getNextEventAttribute()->first();
//        dd($event);
        return view('yoga_classes.show', [
            'yoga_class' => $yoga_class,
            'yoga_classes' => Yoga::whereNull('desactivated_at')->get()->shuffle(),
            'event' => $event
        ]);

    }
}
