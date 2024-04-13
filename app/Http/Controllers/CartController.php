<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Cart;

class CartController extends Controller
{
    public function cart() // ID of the yoga course
    {
//        try {
//            Cart::create([
//                'event_id' => request('modele'),
//                'user_id' => auth()->id(),
//                'status' => 'new',
//            ]);
//        } catch (\Exception  $e){
//            dd($e);
//        }

        return view('dashboard.cart', [
            'cart' => Cart::all()->where('user_id', auth()->id())->where('status', 'new')
        ]);
    }
}
