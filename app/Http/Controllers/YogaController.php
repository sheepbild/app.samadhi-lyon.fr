<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Yoga;
class YogaController extends Controller
{

    public function show(Yoga $yoga_class)
    {
        return view('yoga_classes.show', [
            'yoga_classes' => $yoga_class
        ]);
    }
}
