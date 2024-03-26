<?php

namespace App\Http\Controllers;

use Illuminate\Database\QueryException;
use App\Http\Controllers\Controller;
use App\Models\Therapies;
use App\Models\Yoga;

class ReviewsController extends Controller
{
    public function yogaStore(Yoga $yoga_class){
        request()->validate([
            'name' => 'required',
            'message' => 'required',
            'rating' => 'required'
        ]);

        $yoga_class->reviews()->create([
            'nom' => request('name'),
            'discipline' => request('discipline'),
            'message' => request('message'),
            'is_active' => 1,
            'rating' => request('rating')
        ]);

        return back();
    }

    public function therapieStore(Therapies $therapie){
        request()->validate([
            'name' => 'required',
            'message' => 'required',
            'rating' => 'required'
        ]);

        $therapie->reviews()->create([
            'nom' => request('name'),
            'discipline' => request('discipline'),
            'message' => request('message'),
            'is_active' => 1,
            'rating' => request('rating')
        ]);

        return back();
    }
}
