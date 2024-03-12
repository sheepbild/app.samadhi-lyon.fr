<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\TherapieCategories;
use App\Models\Therapies;

class TherapiesController extends Controller
{
    public function show(Therapies $therapie)
    {

        return view('therapies.show', [
            'therapies' => $therapie
        ]);
    }
}
