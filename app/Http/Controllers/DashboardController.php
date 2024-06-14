<?php

namespace App\Http\Controllers;

use App\Repositories\CartRepository;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    protected $repo;

    public function __construct() {
        $this->repo = new CartRepository();
    }

    public function family()
    {
        $route = 'dashboard.family';
        session()->put('current_route', $route);
        return view($route);
    }

    public function history()
    {
        $route = 'dashboard.history';
        session()->put('current_route', $route);
        return view($route);
    }

    public function account()
    {
        $route = 'dashboard.account';
        session()->put('current_route', $route);
        return view($route);
    }

    public function account_update()
    {
        if($user = auth()->user()) {
            $attributes = request()->validate([
                'photo' => [
                    'nullable',
                    'file',
                    'mimes:jpg,jpeg,gif,png',
                ],
                'account_status' => [
                    'string',
                    'required'
                ],
                'first_name' => [
                    'string',
                    'required'
                ],
                'last_name' => [
                    'string',
                    'required'
                ],
                'tel' => [
                    'string',
                    'required'
                ],
                'email' => [
                    'string',
                    'nullable'
                ],
                'website' => [
                    'string',
                    'nullable'
                ],
                'birth_date' => [
                    'string',
                    'nullable'
                ],
                'sexe' => [
                    'string',
                    'required'
                ],
                'street' => [
                    'string',
                    'nullable'
                ],
                'zip_code' => [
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
                ]
            ]);

            if(request()->photo) {
                $fichier = time() .'_'. request()->photo->getClientOriginalName();
                $chemin = request()->file('photo')->storeAs('', $fichier, 'public');

                $user->update([
                    'avatar_url' => $fichier
                ]);
            }

            $user->update([
                'account_status' => $attributes['account_status'],
                'first_name' => $attributes['first_name'],
                'last_name' => $attributes['last_name'],
                'tel' => $attributes['tel'],
                'email' => $attributes['email'],
                'website' => $attributes['website'],
                'birth_date' => $attributes['birth_date'],
                'sexe' => $attributes['sexe'],
                'street' => $attributes['street'],
                'zip_code' => $attributes['zip_code'],
                'city' => $attributes['city'],
                'country' => $attributes['country'],
            ]);

            return redirect()->back()->with([
                'success' => 'Profil mis à jour avec succès'
            ]);
        } else {
            return redirect()->back()->with([
                'error' => 'Accès non autorisé'
            ]);
        }
    }

    public function orders()
    {
        $route = 'dashboard.orders';
        session()->put('current_route', $route);
        return view($route);
    }

    public function cancel(Event $reservation)
    {
        try {
            $this->repo->destroyReservation($reservation->id);
            if ($reservation->discipline_type != 'therapie'){
                // Remove a vacant place for another potential attendee
                $reservation->update([
                    'participants' => $reservation->participants - 1,
                ]);
                // Update cart into cancel
                $cart = Cart::where('event_id', $reservation->id)->where('user_id', auth()->user()->id)->where('status', '=', 'delivered')->first();
                $cart->update(['status' => 'cancel']);

            } else{
                $this->repo->reattachSlot($reservation);
                if ($reservation->discipline_type == 'therapie') $reservation->update(['deleted_at' => now()]);
            }

        } catch (\Exception $e){
            return back()->with('error', $e);
        }
        return back()->with('message', __('Reservation successfully canceled!'));
    }
}
