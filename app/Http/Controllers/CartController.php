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
        if(request('go_to_cart')) {
            return view('dashboard.cart.cart');
        } else {
            return redirect()->back()->with('success', __('Item successfully added to your cart!'));
        }
    }

    public  function customer()
    {
        return view('dashboard.cart.customer-info');
    }

    public  function booklet()
    {
        return view('dashboard.cart.chose-booklet');
    }

    public  function payment()
    {
//        dd(auth()->user()->booklets);
        if (request('option') == 'use'){
            return view('dashboard.cart.payment-method', [
                'booklets' => auth()->user()->booklets,
                'paymentMode' => null
            ]);
        } else if (request('option') == 'pay'){
            return view('dashboard.cart.payment-method', [
                'booklets' => null,
                'paymentMode' => PaymentMode::all()
            ]);
        } else {
            return back()->with('error', 'You didnt select a payment method');
        }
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
        return redirect()->route('cart')->with('message', __('Item successfully added to your cart!'));
    }

    public function destroy(Cart $cart){
        try {
            $cart->delete();
        } catch(\Exception $e) {
            return back()->with('error', $e);
        }
        return redirect()->route('cart')->with('message', __('Item successfully added to your cart!'));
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
