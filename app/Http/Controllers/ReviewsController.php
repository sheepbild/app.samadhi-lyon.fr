<?php

namespace App\Http\Controllers;

use App\Models\Therapie;
use App\Models\Yoga;

class ReviewsController extends Controller
{
    public function store(Yoga $yoga_class, Therapie $therapie)
    {
        request()->validate([
            'message' => 'required',
            'rating' => 'required'
        ]);

        try {
            $arr = [
                'user_id' => auth()->user()->id,
                'discipline_id' => request('discipline'),
                'discipline_type' => 'yoga',
                'message' => request('message'),
                'is_active' => 0,
                'rating' => request('rating')
            ];
            if (request('discipline') == 'yoga') {
                $yoga_class->reviews()->create($arr);
            } else {
                $therapie->reviews()->create($arr);
            }
        } catch(\Exception $e) {
            return back()->with('error', 'Impossible d\'ajouter un avis');
        }
        return back()->with('message', 'Avis ajouté avec succès');
    }
}
