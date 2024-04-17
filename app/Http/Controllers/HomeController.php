<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TherapieCategorie;
use App\Models\Therapie;
use App\Models\Yoga;

class HomeController extends Controller
{
    public function index()
    {
        session()->put('link', 'home');

        return view('index', [
            'yoga_classes' => Yoga::whereNull('desactivated_at')->get()->shuffle(),
            'therapies' => Therapie::whereNull('desactivated_at')->get()->shuffle(),
            'categories' => TherapieCategorie::all()
        ]);
    }

    public function about()
    {
        session()->put('link', 'about');

        return view('about');
    }
}
