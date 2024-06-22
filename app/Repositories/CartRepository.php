<?php

namespace App\Repositories;


use App\Models\Booklet;
use App\Models\Cart;
use App\Models\Event;
use App\Models\Reservation;
use App\Models\Slot;
use App\Models\User;
use App\Models\UserBooklet;
use Illuminate\Support\Carbon;

class CartRepository {

    protected $num;

    public function add_slot_to_cart($event_id, $timestamp) {
        $this->storeSlot($event_id, $timestamp);
    }

    public function add_to_cart($event_id, $timestamp) {
        $this->store($event);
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

    public function storeSlot($slot_id, $timestamp)
    {
        $slot = Event::find($slot_id);

        $start = Carbon::parse($timestamp);
        $end = clone $start;
        list($hours, $minutes) = explode(':', $slot->discipline->duree_seance);
        $end->addHours($hours)->addMinutes($minutes);

        $event = Event::create([
            'place_id' => $slot->place_id,
            'discipline_id' => $slot->discipline_id,
            'user_id' => $slot->user_id,
            'discipline_type' => 'therapie',
            'date' => $start->format('Y-m-d'),
            'start' => $start->format('Y-m-d H:i:s'),
            'end' => $end->format('Y-m-d H:i:s'),
            'start_time' => $start->format('H:i:s'),
            'end_time' => $end->format('H:i:s'),
            'participants' => 1,
            'presents' => 0,
            'participants_max' => 1,
        ]);

        // Handle the separation of slots events in another method
        $this->separateSlot($slot, $start, $end);

        $this->reservationTherapie($event);
    }

    public function separateSlot(Event $event, $start, $end){
        // Separate the slot

        // If there's only one time interval
        if ($event->start == $start->format('Y-m-d H:i:s') && $event->end == $end->format('Y-m-d H:i:s')){
            $event->delete();
        }

        list($hours, $minutes) = explode(':', $event->discipline->duree_seance);
        $end_extended = clone $end;
        $end_extended->addHours($hours)->addMinutes($minutes);
        $start_extended = clone $start;
        $start_extended->subHours($hours)->subMinutes($minutes);

        // If the first slot is picked
        if ($event->start == $start->format('Y-m-d H:i:s')){
            // Updating
            if($end_extended > $event->end) {
                $event->delete();
            } else {
                $event->update([
                    'start' => $end->format('Y-m-d H:i:s'),
                    'start_time' => $end->format('H:i:s')
                ]);
            }
        }
        // If the last slot is picked
        else if ($event->end == $end->format('Y-m-d H:i:s')){
            // Updating
            if($start_extended < $event->start) {
                $event->delete();
            } else {
                $event->update([
                    'end' => $start->format('Y-m-d H:i:s'),
                    'end_time' => $start->format('H:i:s')
                ]);
            }
        } else { // If an intermediate slot is picked
            //Creating other half
            if($end_extended > $event->end) {
                $event->delete();
            } else {
                Event::create([
                    'place_id' => $event->place_id,
                    'discipline_id' => $event->discipline_id,
                    'user_id' => $event->user_id,
                    'discipline_type' => 'slot',
                    'date' => $event->date,
                    'start_time' => $end->format('H:i:s'),
                    'end_time' => $event->end_time,
                    'start' => $end->format('Y-m-d H:i:s'),
                    'end' => $event->end,
                    'participants' => 0,
                    'presents' => 0,
                    'participants_max' => 1,
                ]);
            }

            if($start_extended < $event->start) {
                $event->delete();
            } else {
                $event->update([
                    'end' => $start->format('Y-m-d H:i:s'),
                    'end_time' => $start->format('H:i:s')
                ]);
            }
        }
    }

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

    public function reservationTherapie(Event $event){
        try {
            auth()->user()->reservation()->create([
                'discipline_id' => $event->discipline_id,
                'discipline_type' => 'therapie',
                'event_id' => $event->id,
                'has_participated' => 0,
                'source' => 'frontend'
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
