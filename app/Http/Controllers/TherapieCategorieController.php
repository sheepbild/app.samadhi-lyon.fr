<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller;
use App\Models\TherapieCategorie;
class TherapieCategorieController extends Controller
{
    public function index()
    {
        return view('index', [
            'therapie_categories' => TherapieCategorie::all()
        ]);
    }
}
