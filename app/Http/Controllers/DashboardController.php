<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Event;
use App\Models\Reservation;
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
                ],
                'instagram_link' => [
                    'string',
                    'nullable'
                ],
                'linkedin_link' => [
                    'string',
                    'nullable'
                ],
                'facebook_link' => [
                    'string',
                    'nullable'
                ]
            ]);

            if (request()->hasFile('photo')) {
                // Validate the file
                request()->validate([
                    'photo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
                ]);

                // Generate a unique file name
                $fileName = time() . '_' . preg_replace('/\s+/', '_', request()->photo->getClientOriginalName());

                // Define the target path
                $targetPath = '/var/www/html/manager.samadhi-lyon.fr/prod/public/storage/' . $fileName;

                // Move the file to the target directory
                request()->file('photo')->move('/var/www/html/manager.samadhi-lyon.fr/prod/public/storage', $fileName);

                // Update the user's avatar_url
                $user->update([
                    'avatar_url' => $fileName
                ]);
            }

            $user->update([
                'account_status' => $attributes['account_status'],
                'first_name' => $attributes['first_name'],
                'last_name' => $attributes['last_name'],
                'name' => $attributes['last_name'] .' '. $attributes['first_name'],
                'tel' => $attributes['tel'],
                //'email' => $attributes['email'],
                'website' => $attributes['website'],
                'birth_date' => $attributes['birth_date'],
                'sexe' => $attributes['sexe'],
                'street' => $attributes['street'],
                'zip_code' => $attributes['zip_code'],
                'city' => $attributes['city'],
                'country' => $attributes['country'],
                'instagram_link' => $attributes['instagram_link'],
                'linkedin_link' => $attributes['linkedin_link'],
                'facebook_link' => $attributes['facebook_link'],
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

    public function cancel(Reservation $reservation)
    {
        $event = $reservation->event;
        try {
            $this->repo->destroyReservation($reservation);
            if ($event->discipline_type != 'therapie'){
                // Remove a vacant place for another potential attendee
                $event->update([
                    'participants' => $event->participants - 1,
                ]);
                if($cart = Cart::where('event_id', $event->id)->where('user_id', auth()->user()->id)->where('status', '=', 'delivered')->first()) {
                    $cart->update(['status' => 'cancel']);
                }

            } else{
                $this->repo->reattachSlot($event);
                if ($event->discipline_type == 'therapie') $event->update(['deleted_at' => now()]);
            }

        } catch (\Exception $e){
            return back()->with('error', $e);
        }
        return back()->with('message', __('Reservation successfully cancelled!'));
    }
}
