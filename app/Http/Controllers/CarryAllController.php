<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Cart;
use Spatie\Sitemap\SitemapGenerator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CarryAllController extends Controller
{
    public function test()
    {
        ini_set('max_execution_time', '30000000');
        SitemapGenerator::create('https://samadhi-lyon.fr')->writeToFile(public_path('/test.xml'));
        dd('brr');
        activity()
            ->performedOn(auth()->user())
            ->causedBy(auth()->user())
            ->withProperties(['accès à la vue' => 'oui'])
            ->log('Initialisation du mot de passe');
        /*foreach(Reservation::all() as $resa) {
            if($event = Event::find($resa->event_id)) {
                $resa->update([
                    'discipline_id' => $event->discipline_id
                ]);
            }
        }*/
        dd('ok');
    }

    public function connectas($id){
        Session::put('rollback', \Auth::user()->id );
        Auth::loginUsingId( $id );

        return Redirect()->route('home');
    }
}
