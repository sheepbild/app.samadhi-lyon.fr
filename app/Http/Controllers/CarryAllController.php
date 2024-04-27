<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Cart;

class CarryAllController extends Controller
{
    public function test()
    {
        foreach(Reservation::all() as $resa) {
            if($event = Event::find($resa->event_id)) {
                $resa->update([
                    'discipline_id' => $event->discipline_id
                ]);
            }
        }
        dd('ok');
    }
}
