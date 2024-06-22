<?php

namespace App\Repositories;


use App\Models\Booklet;
use App\Models\Cart;
use App\Models\Event;
use App\Models\Reservation;
use App\Models\Slot;
use App\Models\User;
use App\Models\UserBooklet;

class CartRepository {

    protected $num;

    public function add_to_cart() {
        if(request('modele')){
            $event = request('modele');
            if (request('start') && request('end')){
                //Capturing all the parameters
                $start = request('start');
                $end = request('end');
                $this->storeSlot($event, $start, $end);
            } else {
                $this->store($event);
            }
        }
    }

    public static function getCartBookletNeeded() {
        $booklets['yoga'] = auth()->user()->pendingCarts->count();

        return $booklets;
    }

    public function getCartBookletSelection() {
        $yogas = self::getCartBookletNeeded()['yoga'];
        $this->num = $yogas;
        $booklets['yoga'] = Booklet::where('object_type', 'yoga')
            ->whereNull('desactivated_at')
            ->where('type', 'collective')
            ->orderByDesc('sessions_nb')->get()
            ->mapWithKeys(function ($booklet) {

            $divisor = $booklet->sessions_nb;
            $count = intdiv($this->num, $divisor);
            $this->num -= $count * $divisor;

            return [$booklet->id => [
                'id' => $booklet->id,
                'title' => $booklet->title,
                'object_type' => $booklet->object_type,
                'price_ttc' => $booklet->price_ttc,
                'tva_percent' => $booklet->tva_percent,
                'sessions_nb' => $booklet->sessions_nb,
                'discount' => optional($booklet->discount)->discount_percent,
                'count' => $count,
                'using_nb' => $booklet->using_nb
            ]];
        });

        return $booklets;
    }

    private function computeOutput($num)
    {
        $tens = intdiv($num, 10);
        $ones = $num % 10;

        $output = '';

        if ($tens > 0) {
            $output .= "{$tens}*10";
        }

        if ($ones > 0) {
            if ($tens > 0) {
                $output .= " + ";
            }
            $output .= "{$ones}*1";
        }

        return $output;
    }

    public function store(int $id){
        if($cart = Cart::where('event_id', $id)->first()) {
            if($cart->status == 'cancel') {
                $cart->update([
                    'status' => 'new'
                ]);
            } else {
                return redirect()->route('cart')->with('error', __('This item has already been added'));
            }
        } else {
            Cart::create([
                'event_id' => request('modele'),
                'user_id' => auth()->id(),
                'status' => 'new',
            ]);
        }
        return redirect()->route('cart')->with('message', __('Item successfully added to your cart!'));
    }

    public function storeSlot(int $id, string $start, string $end)
    {
        try {
            // /Get the event, slot type to update
            $slot = Event::find($id);
            $user = auth()->user();
            // Create a new event for the therapy
            $start_timestamp = $start/1000-21600;
            $end_timestamp = $end/1000-21600;
            //Js timestamps are milliseconds, php are seconds, divide by 1000 to get the real time
            // TODO: Set the timezone to france, for know i just subtracted the difference between timezones
            $event = Event::create([
                'place_id' => $slot->place_id,
                'discipline_id' => $slot->discipline_id,
                'user_id' => $slot->user_id,
                'discipline_type' => 'therapie',
                'date' => date('Y-m-d', $start_timestamp),
                'start' => date('Y-m-d H:i:s', $start_timestamp),
                'end' => date('Y-m-d H:i:s', $end_timestamp),
                'start_time' => date('H:i:s', $start_timestamp),
                'end_time' => date('H:i:s', $end_timestamp),
                'participants' => 1,
                'presents' => 0,
                'participants_max' => 1,
            ]);
            // Handle the separation of slots events in another method
            $this->separateSlot($slot, $start_timestamp, $end_timestamp);

        } catch (\Exception $e){
            return back()->with('error', __('Could\'nt make the reservation'));
        }

        //make the reservation
        $this->reservationTherapie($user, $event);
        return redirect()->route('dashboard.history')->with('message', __('The event has been successfully booked'));

    }

    /**
     *  separateSlot method handles the separation of 'slot' events, when making a reservation for a therapy session
     *  takes into consideration 4 cases:
     *  > Selecting the first interval of time of a slot collection
     *  > Selecting the last interval of time if a slot collection
     *  > Selecting an interval somewhere in the middle of slot the collection
     *  > Selecting the only interval of the slot collection
     *  @param Event $event, the event of the selected time interval
     *  @param int $start_timestamp, the start of the slot collection
     *  @param int $end_timestamp, the end of the slot collection
     */
    public function separateSlot(Event $event, int $start_timestamp, int $end_timestamp){
        // Separate the slot

        // If there's only one time interval
        if ($event->start == date('Y-m-d H:i:s', $start_timestamp) && $event->end == date('Y-m-d H:i:s', $end_timestamp)){
            $event->delete();
        }

        // If the first slot is picked
        if ($event->start == date('Y-m-d H:i:s', $start_timestamp)){
            // Updating
            $event->update([
                'start' => date('Y-m-d H:i:s', $end_timestamp) ,
                'start_time' => date('H:i:s', $end_timestamp)
            ]);
        }
        // If the last slot is picked
        else if ($event->end == date('Y-m-d H:i:s', $end_timestamp)){
            // Updating
            $event->update([
                'end' => date('Y-m-d H:i:s', $start_timestamp) ,
                'end_time' => date('H:i:s', $start_timestamp)
            ]);
        }
        // If an intermediate slot is picked
        else {
            //Creating other half
            Event::create([
                'place_id' => $event->place_id,
                'discipline_id' => $event->discipline_id,
                'user_id' => $event->user_id,
                'discipline_type' => 'slot',
                'date' => $event->date,
                'start_time' => date('H:i:s', $end_timestamp),
                'end_time' => $event->end_time,
                'start' => date('Y-m-d H:i:s', $end_timestamp) ,
                'end' => $event->end,
                'participants' => 0,
                'presents' => 0,
                'participants_max' => 1,
            ]);

            // Updating
            $event->update([
                'end' => date('Y-m-d H:i:s', $start_timestamp) ,
                'end_time' => date('H:i:s', $start_timestamp)
            ]);
        }
    }


    /**
     *  reattachSlot method handles the reattachment of 'slot' events, when cancelling a reservation for a therapy session
     *  takes into consideration 4 cases:
     *  > Selecting the first interval of time of a slot collection
     *  > Selecting the last interval of time if a slot collection
     *  > Selecting an interval somewhere in the middle of slot the collection
     *  > Selecting the only interval of the slot collection
     *  @param Event $event, the event of the selected time interval
     */
    public function reattachSlot(Event $event){
        //search for the slot before and after the event
        $beforeSlot = Event::where('discipline_id', $event->discipline_id)->where('discipline_type', 'slot')->where('end', $event->start)->first();
        $afterSlot = Event::where('discipline_id', $event->discipline_id)->where('discipline_type','=', 'slot')->where('start', '=' ,$event->end)->first();

        // If there's only one time interval
        if(!$beforeSlot && !$afterSlot){
            $event->update([
                'discipline_type' => 'slot'
            ]);
        }

        // If the first slot is picked
        if(!$beforeSlot && $afterSlot){
            $afterSlot->update([
                'start' => $event->start,
                'start_time' => $event->start_time
            ]);

        }

        // If the last slot is picked
        else if(!$afterSlot && $beforeSlot){
            $beforeSlot->update([
                'end' => $event->end,
                'end_time' => $event->end_time
            ]);
        }

        // If an intermediate slot is picked
        else{
            $beforeSlot->update([
                'end' => $afterSlot->end,
                'end_time' => $afterSlot->end_time
            ]);
            $afterSlot->update([
                'deleted_at' => now()
            ]);
        }

    }

    public function reservationTherapie(User $user, Event $event){
        try {
            $user->reservation()->create([
                'discipline_id' => $event->discipline_id,
                'discipline_type' => 'therapie',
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
            $reservation->update([
                'cancelled_at' => now(),
                'deleted_at' => now(),
                'cancelled_by' => auth()->user()->id
            ]);
            if ($reservation->discipline_type != "therapie") {
                // Update the user booklet to add the booklet spent on the reservation
                $user_booklet = UserBooklet::find($reservation->user_booklet_id);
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
