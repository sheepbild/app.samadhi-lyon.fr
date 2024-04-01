<?php

namespace App\Http\Controllers;

use App\Models\Therapies;
use App\Models\Yoga;

class ReviewsController extends Controller
{
    public function store(Yoga $yoga_class, Therapies $therapie)
    {
        request()->validate([
            'name' => 'required',
            'message' => 'required',
            'rating' => 'required'
        ]);

        try{
            if (request('discipline') == 'yoga') {
                $yoga_class->reviews()->create([
                    'nom' => request('name'),
                    'discipline' => request('discipline'),
                    'message' => request('message'),
                    'is_active' => 1,
                    'rating' => request('rating')
                ]);

            } else {
                $therapie->reviews()->create([
                    'nom' => request('name'),
                    'discipline' => request('discipline'),
                    'message' => request('message'),
                    'is_active' => 1,
                    'rating' => request('rating')
                ]);
            }
        } catch(\Exception $e) {
            return back()->with('error', 'unable to add review');
        }
        return back()->with('message', 'Review has been added successfully!');
    }
}
