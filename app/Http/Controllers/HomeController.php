<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TherapieCategories;
use App\Models\Therapies;
use App\Models\Yoga;

class HomeController extends Controller
{
    public function index()
    {
        return view('index', [
            'yoga_classes' => Yoga::all()->shuffle(),
            'therapies' => Therapies::all()->shuffle(),
            'categories' => TherapieCategories::all()
        ]);
    }
}
