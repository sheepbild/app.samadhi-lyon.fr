<?php

namespace App\Repositories;


use App\Models\Cart;
use App\Models\Event;
use App\Models\Reservation;
use App\Models\Slot;
use App\Models\User;
use App\Models\UserBooklet;

class CartRepository {
    public static function getCartBookletNeeded() {
        $booklets['yoga'] = auth()->user()->pendingCarts->count();

        return $booklets;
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

    public function storeSlot(int $id, string $start, string $end)
    {
        try {
            // Get the event, slot type to update
            $slotEvent = Event::find($id);
            $user = auth()->user();
            // Create a new event for the therapy
            $start_timestamp = $start/1000-21600;
            $end_timestamp = $end/1000-21600;
            //Js timestamps are milliseconds, php are seconds, divide by 1000 to get the real time
            // TODO: Set the timezone to france, for know i just subtracted the difference between timezones
            $event = Event::create([
                'place_id' => $slotEvent->place_id,
                'discipline_id' => $slotEvent->discipline_id,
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
            if ($slotEvent->start == date('Y-m-d H:i:s', $start_timestamp) && $slotEvent->end == date('Y-m-d H:i:s', $end_timestamp)){
                $slotEvent->delete();
            }
            // If the first slot is picked
            if ($slotEvent->start == date('Y-m-d H:i:s', $start_timestamp)){
                // Updating
                $slotEvent->update([
                    'start' => date('Y-m-d H:i:s', $end_timestamp) ,
                    'start_time' => date('H:i:s', $end_timestamp)
                ]);
            }
            // If the last slot is picked
            else if ($slotEvent->end == date('Y-m-d H:i:s', $end_timestamp)){
                // Updating
                $slotEvent->update([
                    'end' => date('Y-m-d H:i:s', $start_timestamp) ,
                    'end_time' => date('H:i:s', $start_timestamp)
                ]);
            }
            // If an intermediate slot is picked
            else {
                //Creating other half
                Event::create([
                    'place_id' => $slotEvent->place_id,
                    'discipline_id' => $slotEvent->discipline_id,
                    'discipline_type' => 'slot',
                    'date' => $slotEvent->date,
                    'start_time' => date('H:i:s', $end_timestamp),
                    'end_time' => $slotEvent->end_time,
                    'start' => date('Y-m-d H:i:s', $end_timestamp) ,
                    'end' => $slotEvent->end,
                    'participants' => 1,
                    'presents' => 0,
                    'participants_max' => 1
                ]);

                // Updating
                $slotEvent->update([
                    'end' => date('Y-m-d H:i:s', $start_timestamp) ,
                    'end_time' => date('H:i:s', $start_timestamp)
                ]);
            }
        } catch (\Exception $e){
            return back()->with('error', __('Could\'nt make the reservation'));
        }

        //make the reservation
        $this->reservationSlot($user, $event);
        return redirect()->route('dashboard.history')->with('message', __('The event has been successfully booked'));

    }

    public function reservationSlot(User $user, Event $event){
        try {
            $user->reservation()->create([
                'discipline_id' => $event->discipline_id,
                'discipline_type' => 'therapy',
                'event_id' => $event->id,
                'has_participated' => 0,
                'student_id' => $user->id
            ]);
        } catch (\Exception $e){
            return back()->with('error', __('Could\'nt make the reservation'));
        }
    }

    public function destroyReservation(int $event){
        try{
            $reservation = Reservation::where('event_id', $event)->where('student_id', auth()->user()->id)->first();
            $currentEvent = Event::find($event);

            $reservation->update([
                'cancelled_at' => now(),
                'cancelled_by' => auth()->user()->id
            ]);

            if ($reservation->discipline_type == 'yoga' || $reservation->discipline_type == 'workshop' || $reservation->discipline_type == 'training') {
                // Update the event  to add the vacant place
                // Update the user booklet to add the booklet spent on the reservation
                $user_booklet = UserBooklet::find($reservation->user_booklet_id);
                $currentEvent->update([
                    'participants' => $event->participants - 1,
                ]);
                $user_booklet->update([
                    'sessions_used' => $user_booklet->sessions_used - 1,
                    'sessions_left' => $user_booklet->sessions_left + 1
                ]);
            }

        } catch (\Exception $e){
            return back()->with('error', $e);
        }
    }


}
