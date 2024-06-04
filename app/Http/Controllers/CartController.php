<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Booklet;
use App\Models\Event;
use App\Models\PaymentMode;
use App\Models\Cart;
use App\Models\Slot;
use App\Models\User;
use App\Models\UserBooklet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use mysql_xdevapi\Exception;

class CartController extends Controller
{
    public function cart() // ID of the yoga course
    {
        if(request('modele')){
            $id = request('modele');
            if (request('start') && request('end') && request('discipline')){
                //Capturing all the parameters
                $discipline = request('discipline');
                $start = request('start');
                $end = request('end');
                $this->storeSlot($id, $discipline ,$start, $end);
            } else{
                $this->store($id);
            }
        }
        if(request('go_to_cart')) {
            return view('dashboard.cart.cart');
        } elseif(request('add_to_cart')) {
            return redirect()->back()->with('success', __('Item successfully added to your cart!'));
        }

        return view('dashboard.cart.cart');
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
                //Change cart state from new -> delivered
                $bookletCard = UserBooklet::find(request('booklet'));
                if ($bookletCard){
                    $bookletCard->update([
                        'sessions_left' => $bookletCard->sessions_left - 1,
                        'sessions_used' => $bookletCard->sessions_used + 1
                    ]);
                }
                //Remove one the sessions_left
                $cart->update([
                    'status' => 'delivered'
                ]);
            }
        } catch (\Exception $e){
            return back()->with('error', __('Could\'nt make the reservation'));
        }
        return back()->with('message', __('The event has been successfully booked'));
    }

    public function reservationSlot(User $user, Event $event){
//        try {
            $user->reservation()->create([
                'discipline_id' => $event->discipline_id,
                'discipline_type' => 'therapy',
                'event_id' => $event->id,
                'has_participated' => 0,
                'student_id' => $user->id
            ]);
//        } catch (\Exception $e){
//            return back()->with('error', __('Could\'nt make the reservation'));
//        }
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

    public function storeSlot(int $id, int $discipline, string $start, string $end)
    {
        try {
            // Get the slot object
            $slot = Slot::find($id);
            $user = auth()->user();
            // Create a new event for the therapy
            $start_timestamp = $start/1000-21600;
            $end_timestamp = $end/1000-21600;
            //Js timestamps are milliseconds, php are seconds, divide by 1000 to get the real time
            // TODO: Set the timezone to france, for know i just subtracted the difference between timezones
            $event = Event::create([
                'place_id' => $slot->place_id,
                'discipline_id' => $discipline,
                'discipline_type' => 'therapie',
                'date' => date('Y-m-d', $start_timestamp),
                'start' => date('Y-m-d H:i:s', $start_timestamp),
                'end' => date('Y-m-d H:i:s', $end_timestamp),
                'start_time' => date('H:i:s', $start_timestamp),
                'end_time' => date('H:i:s', $end_timestamp),
                'participants' => 1,
                'presents' => 0,
                'participants_max' => 1
            ]);

            // Separate the slot
            // If there's only one hour interval
            if ($slot->start == date('Y-m-d H:i:s', $start_timestamp) && $slot->end == date('Y-m-d H:i:s', $end_timestamp)){
                $slot->delete();
            }
            // If the first slot is picked
            if ($slot->start == date('Y-m-d H:i:s', $start_timestamp)){
                // Updating
                $slot->update([
                    'start' => date('Y-m-d H:i:s', $end_timestamp) ,
                    'start_time' => date('H:i:s', $end_timestamp)
                ]);
            }
            // If the last slot is picked
            else if ($slot->end == date('Y-m-d H:i:s', $end_timestamp)){
                // Updating
                $slot->update([
                    'end' => date('Y-m-d H:i:s', $start_timestamp) ,
                    'end_time' => date('H:i:s', $start_timestamp)
                ]);
            }
            // If an intermediate slot is picked
            else {
                //Creating other half
                Slot::create([
                    'place_id' => $slot->place_id,
                    'user_id' => $slot->user_id,
                    'date' => $slot->date,
                    'start_time' => date('H:i:s', $end_timestamp),
                    'end_time' => $slot->end_time,
                    'start' => date('Y-m-d H:i:s', $end_timestamp) ,
                    'end' => $slot->end
                ]);

                // Updating
                $slot->update([
                    'end' => date('Y-m-d H:i:s', $start_timestamp) ,
                    'end_time' => date('H:i:s', $start_timestamp)
                ]);
            }
        } catch (\Exception $e){
            return back()->with('error', __('Could\'nt make the reservation'));
        }

        //make the reservation
        $this->reservationSlot($user, $event);
        return back()->with('message', __('The event has been successfully booked'));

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
        return redirect()->route('cart')->with('message', __('Your order has been canceled!'));
    }
}
