<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Setting;
use App\Models\TherapieCategorie;
use App\Models\Therapie;
use App\Models\Yoga;
use App\Repositories\EventRepository;
use DateTime;

class HomeController extends Controller
{
    public function index()
    {
        session()->put('link', 'home');

        $settings = \App\Models\Setting::where('key', 'samadhi')->first();

        return view('index', [
            'yoga_classes' => Yoga::whereNull('desactivated_at')->get()->shuffle(),
            'therapies' => Therapie::whereNull('desactivated_at')->get()->shuffle(),
            'categories' => TherapieCategorie::all(),
            'settings' => $settings
        ]);
    }

    public function about()
    {
        session()->put('link', 'about');

        $settings = Setting::first();

        return view('about')->with([
            'settings' => $settings
        ]);
    }
}
