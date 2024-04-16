<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Cart;

class CartController extends Controller
{
    public function cart() // ID of the yoga course
    {
        if (request('modele')){
            if(Cart::where('event_id', request('modele'))->where('user_id', auth()->user()->id)->first()) {
                redirect(route('cart'))->with([
                    'error', __('This event is already added to the cart')
                ]);
            } else {
                $this->store();
            }
        }
        return view('dashboard.cart', [
            'cart' => Cart::all()->where('user_id', auth()->id())->where('status', 'new')
        ]);
    }

    public function store(){
        Cart::create([
            'event_id' => request('modele'),
            'user_id' => auth()->id(),
            'status' => 'new',
        ]);
    }

}
