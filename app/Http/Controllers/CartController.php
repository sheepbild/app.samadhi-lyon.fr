<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\PaymentMode;
use App\Models\Cart;
use App\Models\UserBooklet;
use Illuminate\Http\Request;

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

    public function showPayment(){
        if (request()->session()->get('option') == 'use'){
            session()->keep(['option']);
            return view('dashboard.cart.payment-method', [
                'booklets' => $this->getBooklets(),
                'paymentMode' => null,
            ]);
        } else {
            return view('dashboard.cart.payment-method', [
                'booklets' => null,
                'paymentMode' => PaymentMode::all(),
            ]);
        }
    }

    public function payment()
    {
        if (request('option') == 'use'){
            return redirect()->route('cart.payment.method')->with(['option' => 'use']);
        } else if (request('option') == 'pay'){
            return redirect()->route('cart.payment.method')->with(['option' => 'pay']);
        } else {
            return back()->with('error', __('You didnt select a payment method'));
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

    //Getting both the information from Userbooklet table and Booklet table in one collection
    public function getBooklets(){
        $booklets = auth()->user()->booklets;
        $userBooklets =  UserBooklet::where([
            ['user_id', '=', auth()->user()->id],
            ['sessions_left', '>', 0]
        ])->get();

        for ($i = 0; $i < count($booklets); $i++) {
            $booklets->get($i)->userBooklet = $userBooklets->get($i);
        }

        return $booklets;
    }

}
