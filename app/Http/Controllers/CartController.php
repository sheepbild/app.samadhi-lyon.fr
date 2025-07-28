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
        $event_id = request()->input('event_id');
        $family_member = request()->input('family_member');
        $booklet = request()->input('booklet');
        $this->repo->add_to_cart($event_id, $family_member, $booklet);
    }

    public function update_pending_cart() {
        if(auth()->user() && auth()->user()->pendingCarts->count()) {
            return auth()->user()->pendingCarts->count();
        }
    }

    public function step_1()
    {
        session()->put('link', 'cart');
        foreach(auth()->user()->pendingCarts->where('status', 'new') as $cart) {
            if(auth()->user()->reservation->whereNull('cancelled_at')->pluck('event_id')->contains($cart->event_id)) {
                $cart->delete();
            }
        }
        return view('dashboard.cart.step_1');
    }

    public function payment_success($mode = 0)
    {
        $secret = session()->get('secret');
        Stripe::setApiKey(env($secret));

        $session = Session::retrieve(request()->get('session_id'));

        foreach(UserBooklet::where('session_id', $session->id)->whereNull('paid_at')->get() as $booklet) {
            $booklet->update([
                'paid_at' => now(),
                'expired_at' => $booklet->calculate_expired_at()
            ]);
        }

        if($mode) {
            return redirect()->route('cart.step_3')->with('success', 'Vous pouvez maintenant terminer votre réservation.');
        } else {
            session()->forget('pay_cart');

            return view('dashboard.cart.payment-successful', [
                'session_id' => $session->id
            ]);
        }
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

        return redirect()->route('cart.step_3');
    }

    public function step_2()
    {
        return view('dashboard.cart.step_2');
    }

    public function step_3()
    {
        $booklets_calculated = $this->repo->getCartBookletSelection();
        $booklets_active = $this->repo->getActiveUserBookletSelection();
        $booklets_needed = CartRepository::getCartBookletNeeded();

        session()->put('pay_cart', true);
        return view('dashboard.cart.step_3', [
            'booklets_calculated' => $booklets_calculated,
            'booklets_active' => $booklets_active,
            'booklets_needed' => $booklets_needed,
        ]);
    }

    public function buy_booklets($mode = 0)
    {
        $booklet_active = $this->repo->getActiveBooklet();

        $pay_cart = request()->input('pay_cart');
        return view('dashboard.cart.buy_booklets', [
            'booklet_active' => $booklet_active,
            'paymentMode' => PaymentMode::all(),
            'pay_cart' => $pay_cart,
            'mode' => $mode
        ]);
    }

    public function checkout($mode = 0)
    {
        if(request()->input('pay_cart')) {
            return redirect()->route('cart.buy_booklets', [1]);
        }
        if(request()->input('consume_booklets')) {
            $booklets_needed = CartRepository::getCartBookletNeeded();
            $booklets_needed_details = CartRepository::getCartBookletNeededDetails();
            $booklets_active = $this->repo->getActiveBooklet();

            foreach($booklets_needed as $b_title => $b) {
                $filtered = $booklets_active->filter(function ($item, $key) use ($b_title) {
                    return str_contains($key, $b_title);
                });
                // If you want to get the first match
                $ub = $filtered->first();
                $booklets = $ub['booklets'];
                $total = $b;
                $details = $booklets_needed_details[$b_title];

                foreach($details as $cart) {
                    if(!Reservation::where('event_id', $cart->event_id)->where('student_id', $cart->user_id)->whereNull('cancelled_at')->first()) {
                        $event = Event::find($cart->event_id);
                        $discipline = $event->discipline;

                        if(get_class($discipline) == 'App\Models\Yoga') {
                            $type = 'yoga';
                        } else {
                            \Sentry\captureMessage("Type de discipline inconnu !");
                            return redirect()->back()->with('error', 'Une erreur est survenue lors du paiement : type de discipline inconnu');
                        }

                        $booklets_id = Booklet::where(function($query) use ($discipline, $type) {
                            return $query->whereJsonContains('discipline_ids', strval($discipline->id))->orWhere(function($query) use ($discipline, $type) {
                                return $query->where('discipline_ids', '[]')->where('object_type', $type)->where('company', $discipline->company);
                            });
                        })->get()->pluck('id')->toArray();

                        $user_booklet = auth()->user()->active_user_booklets->whereIn('booklet_id', $booklets_id)->first();

                        if($event->participants == $event->participants_max) {
                            return redirect()->back()->with('error', 'Oops ! Quelqu\'un a été plus rapide : le cours de '. $event->discipline->title .' n\'est plus disponible.');
                        }
                        if($user_booklet) {
                            $user_booklet->update([
                                'sessions_left' => $user_booklet->sessions_left - 1,
                                'sessions_used' => $user_booklet->sessions_used + 1
                            ]);

                            $event->update([
                                'participants' => $event->participants + 1,
                            ]);

                            $cart->update([
                                'status' => 'delivered'
                            ]);

                            auth()->user()->reservation()->create([
                                'discipline_id' => $cart->event->discipline_id,
                                'discipline_type' => $cart->event->discipline_type,
                                'user_booklet_id' => $user_booklet->id,
                                'event_id' => $cart->event_id,
                                'session_id' => $user_booklet->session_id,
                                'has_participated' => 0,
                                'student_id' => $cart->user_id,
                                'debitor_id' => $cart->user_id,
                                'source' => 'Réservation côté client',
                                'reservation_email_to_prof_sent_at' => now()
                            ]);
                        } else {
                            \Sentry\captureMessage("Problème de paiement !");
                            return redirect()->back()->with('error', 'Une erreur est survenue lors du paiement.');
                        }
                    }
                }
            }

            return redirect()->route('dashboard.history')->with('success', 'Réservation effectuée avec succès !');
        }

        $totalPrice = 0;

        $create_booklets = 0;

        $pd = [];

        foreach (Booklet::all() as $booklet) {
            if ($b = request()->input('nb_booklet_' . $booklet->id)) {
                if ($b != 0) {
                    if(!isset($company)) {
                        $company = $booklet->company;
                    } elseif($company != $booklet->company) {
                        \Sentry\captureMessage("Problème double entreprise ! ". auth()->user()->name);
                        return redirect()->back()->with('error', 'Une erreur est survenue lors du paiement : choisissez un seul carnet.');
                    }

                    $pd[] = [
                        'price_data' => [
                            'currency' => 'eur',
                            'product_data' => [
                                'name' => $booklet->title,
                            ],
                            'unit_amount' => $booklet->price_ttc_avec_discount*100,
                        ],
                        'quantity' => $b,
                    ];
                }
            }
        }

        if(!count($pd)) {
            return redirect()->back()->with('error', 'Vous n\'avez séléctionné aucun carnet d\'offre.');
        }

        if($company == 'samadhi') {
            $secret = 'STRIPE_SECRET_SAMADHI';
        } else {
            $secret = 'STRIPE_SECRET_CP';
        }
        $stripe = new \Stripe\StripeClient(env($secret));
        session()->put('secret', $secret);

        $checkout_session = $stripe->checkout->sessions->create([
            'line_items' => $pd,
            'mode' => 'payment',
            'customer_email' => auth()->user()->email,
            'success_url' => route('cart.payment_success', [$mode], true) .'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => route('cart.step_1', [], true),
        ]);

        foreach (Booklet::all() as $booklet) {
            if ($b = request()->input('nb_booklet_' . $booklet->id)) {
                $i = 0;
                if ($b != 0) {
                    $bk = UserBooklet::where('user_id', auth()->user()->id)->where('booklet_id', $booklet->id)->whereNotNull('paid_at')->first();
                    if((!$booklet->using_number || $booklet->using_number != 0) && ($b > $booklet->using_number || $bk)) {
                        return redirect()->back()->with('error', 'Vous ne pouvez choisir un carnet découverte qu\'une seule fois.');
                    }
                    while ($i < $b) {
                        $ub = UserBooklet::create([
                            'user_id' => auth()->user()->id,
                            'booklet_id' => $booklet->id,
                            'sessions_used' => 0,
                            'sessions_left' => $booklet->sessions_nb,
                            'sessions_total' => $booklet->sessions_nb,
                            'payment_mode_id' => 7,
                            'tva_percent' => $booklet->tva_percent,
                            'price_ttc' => $booklet->price_ttc_avec_discount,
                            'validity_numero' => $booklet->validity_numero,
                            'validity_period' => $booklet->validity_period,
                            'session_id' => $checkout_session->id,
                            'paid_at' => null,
                            'source' => 'frontend',
                        ]);

                        $ub->update([
                            'expired_at' => $ub->calculate_expired_at()
                        ]);

                        $i++;
                    }
                }
            }
        }

        header("HTTP/1.1 303 See Other");
        header("Location: " . $checkout_session->url);
    }

    public function destroy(Cart $cart)
    {
        try {
            $cart->delete();
        } catch (\Exception $e) {
            return back()->with('error', $e);
        }
        return redirect()->route('cart.step_1')->with('message', __('Item successfully removed from your cart!'));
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
        return redirect()->route('cart.step_1')->with('message', __('Your order has been cancelled!'));
    }
}
