<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TherapieCategories;
use App\Models\Therapie;
use App\Models\Yoga;

class HomeController extends Controller
{
    public function index()
    {
        return view('index', [
            'yoga_classes' => Yoga::whereNull('desactivated_at')->get()->shuffle(),
            'therapies' => Therapie::whereNull('desactivated_at')->get()->shuffle(),
            'categories' => TherapieCategories::all()
        ]);
    }
}
