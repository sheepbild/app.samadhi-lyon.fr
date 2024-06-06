<?php

namespace App\Repositories;


use App\Models\Cart;
use App\Models\Event;
use App\Models\Slot;
use App\Models\User;

class CartRepository {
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

}
