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
use Stripe\Checkout\Session;
use Stripe\Climate\Order;
use Stripe\Stripe;

class CartController extends Controller
{
    protected $repo;

    public function __construct()
    {
        $this->repo = new CartRepository();
    }

    public function add_slot_to_cart() {
        $event_id = request()->input('slot_id');
        $timestamp = request()->input('timestamp');
        $this->repo->add_slot_to_cart($event_id, $timestamp);
    }

    public function add_to_cart() {
        $event_id = request()->input('slot_id');
        $timestamp = request()->input('timestamp');
        $this->repo->add_to_cart($event_id, $timestamp);
    }

    public function cart()
    {
        return view('dashboard.cart.cart');
    }

    public function payment_success()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = Session::retrieve(request()->get('session_id'));

        foreach(UserBooklet::where('session_id', $session->id)->get() as $booklet) {
            $booklet->update([
                'paid_at' => now()
            ]);
        }

        $carts = auth()->user()->pendingCarts;
        foreach ($carts as $cart) {
            //Create a reservation

            //Remove one the sessions_left
            $bookletCard = UserBooklet::find(request('booklet'));
            if ($bookletCard) {
                $bookletCard->update([
                    'sessions_left' => $bookletCard->sessions_left - 1,
                    'sessions_used' => $bookletCard->sessions_used + 1
                ]);
            }

            $event = Event::find($cart->event_id);
            $event->update([
                'participants' => $event->participants + 1,
            ]);

            //Change cart state from new -> delivered
            $cart->update([
                'status' => 'delivered'
            ]);

            auth()->user()->reservation()->create([
                'discipline_id' => $cart->event->discipline_id,
                'discipline_type' => $cart->event->discipline_type,
                'event_id' => $cart->event_id,
                'user_booklet_id' => request('booklet'),
                'session_id' => $session->id,
                'has_participated' => 0,
                'student_id' => $cart->user_id
            ]);

        }

        return view('dashboard.cart.payment-successful', [
            'session_id' => $session->id
        ]);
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

    public function customer()
    {
        return view('dashboard.cart.customer-info');
    }

    public function booklet()
    {
        return view('dashboard.cart.chose-booklet');
    }

    public function showPayment()
    {
        $booklets_calculated = $this->repo->getCartBookletSelection();
        if (request()->session()->get('option') == 'use') {
            session()->keep(['option']);
            return view('dashboard.cart.payment-method', [
                'booklets' => auth()->user()->getBooklets(),
                'booklets_calculated' => $booklets_calculated,
                'paymentMode' => null,
            ]);
        } else {
            return view('dashboard.cart.payment-method', [
                'booklets_calculated' => $booklets_calculated,
                'booklets' => null,
                'paymentMode' => PaymentMode::all(),
            ]);
        }
    }

    public function payment()
    {
        if (request('option') == 'use') {
            return redirect()->route('cart.payment.method')->with(['option' => 'use']);
        } else if (request('option') == 'pay') {
            return redirect()->route('cart.payment.method')->with(['option' => 'pay']);
        } else {
            return back()->with('error', __('You didnt select a payment method'));
        }
    }

    public function checkout(Request $request, User $user)
    {
        $stripe = new \Stripe\StripeClient(env('STRIPE_SECRET'));
        $totalPrice = 0;

        $create_booklets = 0;

        foreach (Booklet::all() as $booklet) {
            if ($b = request()->input('nb_booklet_' . $booklet->id)) {
                if ($b != 0) {
                    $pd[] = [
                        'price_data' => [
                            'currency' => 'eur',
                            'product_data' => [
                                'name' => $booklet->title,
                            ],
                            'unit_amount' => $booklet->price_ttc*100,
                        ],
                        'quantity' => $b,
                    ];
                }
            }
        }

        $checkout_session = $stripe->checkout->sessions->create([
            'line_items' => $pd,
            'mode' => 'payment',
            'customer_email' => auth()->user()->email,
            'success_url' => route('cart.payment.success', [], true) .'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('cart.payment.cancel', [], true),
        ]);

        foreach (Booklet::all() as $booklet) {
            if ($b = request()->input('nb_booklet_' . $booklet->id)) {
                $i = 0;
                if ($b != 0) {
                    while ($i <= $b) {
                        $ub = UserBooklet::create([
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
                            'session_id' => $checkout_session->id,
                            'paid_at' => null,
                        ]);

                        $i++;
                    }
                }
            }
        }

        header("HTTP/1.1 303 See Other");
        header("Location: " . $checkout_session->url);
    }

    public function reservation(User $user)
    {
        try {
            //Making a reservation for each pending Cart
            $carts = auth()->user()->pendingCarts;
            foreach ($carts as $cart) {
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
                if ($bookletCard) {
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
        } catch (\Exception $e) {
            return back()->with('error', __('Could\'nt make the reservation'));
        }
        return redirect()->route('dashboard.history')->with('message', __('The event has been successfully booked'));
    }

    public function destroy(Cart $cart)
    {
        try {
            $cart->delete();
        } catch (\Exception $e) {
            return back()->with('error', $e);
        }
        return redirect()->route('cart')->with('message', __('Item successfully removed from your cart!'));
    }

    public function cancel(Cart $cart)
    {
        try {
            $cart->update([
                'status' => 'cancel'
            ]);
        } catch (\Exception $e) {
            return back()->with('error', $e);
        }
        return redirect()->route('cart')->with('message', __('Your order has been cancelled!'));
    }
}
