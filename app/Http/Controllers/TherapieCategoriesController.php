<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\TherapieCategories;
class TherapieCategoriesController extends Controller
{
    public function index()
    {
        return view('index', [
            'therapie_categories' => TherapieCategories::all()
        ]);
    }
}
