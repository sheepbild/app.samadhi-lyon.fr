<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PaymentMode;
use App\Models\User;
use App\Models\Cart;
use Illuminate\Auth\Events\PasswordReset;

class CartController extends Controller
{
    public function cart() // ID of the yoga course
    {
        if(request('modele')){
            $id = request('modele');
            $this->store($id);
        }
        return view('dashboard.cart.cart');
    }

    public  function customer()
    {
        return view('dashboard.cart.customer-info');
    }

    public  function booklet()
    {
        return view('dashboard.cart.chose-booklet', [
            'payment_mode' => PaymentMode::all(),
        ]);
    }

    public  function payment()
    {
        return view('dashboard.cart.payment-method');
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
            return redirect()->route('cart')->with('error', 'This item has already been added');
        }
        return redirect()->route('cart')->with('message', 'Item has been added to cart successfully!');
    }

    public function destroy(Cart $cart){
        try {
            $cart->delete();
        } catch(\Exception $e) {
            return back()->with('error', $e);
        }
        return redirect()->route('cart')->with('message', 'Item has been removed from cart!');
    }

    public function selectPaymentMode(PaymentMode $paymode){
        dd(request('option'));
        if (request('option') == 'use') {}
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
