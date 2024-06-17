<?php

namespace App\Http\Controllers;

use App\Models\Booklet;
use App\Models\Event;
use App\Models\PaymentMode;
use App\Models\Cart;
use App\Models\Reservation;
use App\Models\Slot;
use App\Models\User;
use App\Models\UserBooklet;
use App\Repositories\CartRepository;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected $repo;

    public function __construct() {
        $this->repo = new CartRepository();
    }
    public function cart() // ID of the yoga course
    {
        if(request('modele')){
            $event = request('modele');
            if (request('start') && request('end')){
                //Capturing all the parameters
                $start = request('start');
                $end = request('end');
                $this->repo->storeSlot($event, $start, $end);
            } else {
                $this->repo->store($event);
            }
        }
        if(request('go_to_cart')) {
            return view('dashboard.cart.cart');
        } elseif(request('add_to_cart')) {
            return redirect()->back()->with('success', __('Item successfully added to your cart!'));
        }

        return view('dashboard.cart.cart');
    }

    public function update_customer()
    {
        $attributes = request()->validate([
            'street' => [
                'string',
                'nullable'
            ],
            'city' => [
                'string',
                'nullable'
            ],
            'country' => [
                'string',
                'nullable'
            ],
            'zip_code' => [
                'string',
                'nullable'
            ],
        ]);

        auth()->user()->update([
            'street' => $attributes['street'],
            'city' => $attributes['city'],
            'country' => $attributes['country'],
            'zip_code' => $attributes['zip_code'],
        ]);

        return redirect()->route('cart.info');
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
                'booklets' => auth()->user()->getBooklets(),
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

    public function checkout(Request $request, User $user){
        $booklet = Booklet::find($request->booklet);
        $amount = round(($booklet->price_ttc * $booklet->tva_percent)/100) + $booklet->price_ttc;
        //Saving usersBooklets
        try {
            UserBooklet::create([
                'user_id' => $user->id,
                'booklet_id' => $booklet->id,
                'sessions_used' => 0,
                'sessions_left' => $booklet->sessions_nb,
                'sessions_total' => $booklet->sessions_nb,
                'payment_mode_id' => 7,
                'tva_percent' => $booklet->tva_percent,
                'price_ttc' => $booklet->price_ttc,
                'validity_numero' => $booklet->validity_numero,
                'validity_period' => $booklet->validity_period,
            ]);
            if (!is_null($request->payment_method)) {
                $user->charge($amount, $request->payment_method);
            } else {
                redirect()->back()->with([
                    'option' => 'use',
                    'message' => 'The payment was successful!'
                ]);
            }
        } catch (\Exception $e){
            return redirect()->back()->with('error', __('Could\'nt make the payment'));
        }
    }

    public function reservation(User $user){
        try {
            //Making a reservation for each pending Cart
            $carts = auth()->user()->pendingCarts->where('status', '!=', 'cancel');
            foreach($carts as $cart){
                //Create a reservation
                $user->reservation()->create([
                    'discipline_id' => $cart->event->discipline_id,
                    'discipline_type' => $cart->event->discipline_type,
                    'event_id' => $cart->event_id,
                    'user_booklet_id' => request('booklet'),
                    'has_participated' => 0,
                    'student_id' => $cart->user_id
                ]);

                //Remove one the sessions_left
                $bookletCard = UserBooklet::find(request('booklet'));
                if ($bookletCard){
                    $bookletCard->update([
                        'sessions_left' => $bookletCard->sessions_left - 1,
                        'sessions_used' => $bookletCard->sessions_used + 1
                    ]);
                }

                //Update the event remove vacant place in participants attribute
                $event = Event::find($cart->event_id);
                $event->update([
                    'participants' => $event->participants + 1,

                ]);

                //Change cart state from new -> delivered
                $cart->update([
                    'status' => 'delivered'
                ]);

            }
        } catch (\Exception $e){
            return back()->with('error', __('Could\'nt make the reservation'));
        }
        return redirect()->route('dashboard.history')->with('message', __('The event has been successfully booked'));
    }

    public function destroy(Cart $cart){
        try {
            $cart->delete();
        } catch(\Exception $e) {
            return back()->with('error', $e);
        }
        return redirect()->route('cart')->with('message', __('Item successfully removed from your cart!'));
    }

    public function cancel(Cart $cart){
        try {
            $cart->update([
                'status' => 'cancel'
            ]);
        } catch(\Exception $e) {
            return back()->with('error', $e);
        }
        return redirect()->route('cart')->with('message', __('Your order has been canceled!'));
    }
}
