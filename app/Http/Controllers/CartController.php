<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Cart;

class CartController extends Controller
{
    public function cart() // ID of the yoga course
    {
        if(request('modele')){
            $id = request('modele');
            $this->store($id);
        }
        return view('dashboard.cart.cart', [
            'cart' => Cart::all()->where('user_id', auth()->id())->where('status', 'new')
        ]);
    }

    public  function customer()
    {
        return view('dashboard.cart.customer-info' , []);
    }

    public function store(int $id){
        $cart = Cart::where('event_id', $id)->first();
        if (!$cart){
            Cart::create([
                'event_id' => request('modele'),
                'user_id' => auth()->id(),
                'status' => 'new',
            ]);
        } else{
            return redirect()->route('cart')->with('message', 'This item has already been added');
        }
    }

    public function destroy(Cart $cart){
        try {
            $cart->delete();
        } catch(\Exception $e) {
            return back()->with('error', $e);
        }
        return redirect()->route('cart')->with('message', 'Item has been removed from cart!');
    }

    public function cancel(Cart $cart){
        try {
            $cart->update([
                'status' => 'cancel'
            ]);
        } catch(\Exception $e) {
            return back()->with('error', $e);
        }
        return redirect()->route('cart')->with('message', 'Your order has been canceled!');
    }

}
