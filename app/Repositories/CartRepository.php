<?php

namespace App\Repositories;


use App\Models\Booklet;
use App\Models\Cart;
use App\Models\Event;
use App\Models\Reservation;
use App\Models\Slot;
use App\Models\User;
use App\Models\UserBooklet;
use App\Models\Yoga;
use Exception;
use Illuminate\Support\Carbon;

class CartRepository {

    protected $num;

    public function add_slot_to_cart($event_id, $timestamp) {
        $this->storeSlot($event_id, $timestamp);
    }

    public function add_to_cart($event_id, $family_member, $booklet) {
        $this->store($event_id, $family_member, $booklet);
    }

    public static function getCartBookletNeeded() {
        $booklets = [];
        foreach(auth()->user()->pendingCarts as $cart) {
            if($booklet = $cart->event->discipline->booklets->first()) {
                $ids = $booklet->discipline_ids;
                $title = implode(', ', Yoga::whereIn('id', $ids)->get()->pluck('title')->toArray());

                if(isset($booklets[$title]))
                    $booklets[$title] += 1;
                else
                    $booklets[$title] = 1;
            } else {
                if(isset($booklets[__('Yoga Booklet')]))
                    $booklets[__('Yoga Booklet')] += 1;
                else
                    $booklets[__('Yoga Booklet')] = 1;
            }
        }

        return $booklets;
    }

    public static function getCartBookletNeededDetails() {
        $booklets = [];
        foreach(auth()->user()->pendingCarts as $cart) {
            if($booklet = $cart->event->discipline->booklets->first()) {
                $ids = $booklet->discipline_ids;
                $title = implode(', ', Yoga::whereIn('id', $ids)->get()->pluck('title')->toArray());

                $booklets[$title][] = $cart;
            } else {
                $booklets[__('Yoga Booklet')][] = $cart;
            }
        }

        return $booklets;
    }

    public function setup_booklet_map($booklet) {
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
    }

    public function getCartBookletSelection() {
        $booklets = [];

        foreach($this->getActiveUserBookletSelection() as $selection) {
            $booklets[$selection['title']] = Booklet::where('object_type', $selection['object_type'])->where('company', $selection['company'])
                ->whereNull('desactivated_at')
                ->where('type', $selection['type'])
                ->orderByDesc('sessions_nb')->get()
                ->mapWithKeys(function($booklet) {
                    return $this->setup_booklet_map($booklet);
                });
        }

        return $booklets;
    }

    public function getActiveUserBookletSelection() {
        // Step 1: Fetch the active booklets
        $activeBooklets = auth()->user()->active_user_booklets;

        // Step 2: Group the booklets by unique keys (type, discipline_id, object_type, company)
        $groupedBooklets = $activeBooklets->groupBy(function($booklet) {
            return $booklet->booklet->type . '|' . $booklet->booklet->getRawOriginal('discipline_ids') . '|' . $booklet->booklet->object_type . '|' . $booklet->booklet->company . '|' . $booklet->booklet->category;
        });

        // Step 3: Sum the sessions_left for each group
        $summedSessions = $groupedBooklets->map(function($group) {
            return $group->sum('sessions_left');
        });

        // Optional: Convert to a more readable format if needed
        $result = $groupedBooklets->mapWithKeys(function($group, $key) use ($summedSessions) {
            [$type, $discipline_ids, $object_type, $company, $category] = explode('|', $key);
            if($discipline_ids != '[]' && $object_type == 'yoga') {
                $ids = explode(',', str_replace(['[', ']', '"'], '', $discipline_ids));
                if($object_type == 'yoga' && $company == 'samadhi' && $category = 'general') {
                    $title = __('Yoga Booklet');
                } else {
                    $title = implode(', ', Yoga::whereIn('id', $ids)->get()->pluck('title')->toArray());
                }
            } elseif($object_type == 'yoga' && $company == 'samadhi' && $category = 'general') {
                $title = __('Yoga Booklet');
            } else {
                $title = '';
            }

            return [$title => [
                'title' => $title,
                'type' => $type,
                'discipline_ids' => $discipline_ids,
                'object_type' => $object_type,
                'company' => $company,
                'total_sessions_left' => $summedSessions[$key],
            ]];
        });

        return $result;
    }


    public function getActiveBooklet($company = null) {
        // Step 1: Fetch the active booklets
        if($company) {
            $booklets = Booklet::whereNull('desactivated_at')->where('object_type', 'yoga')->where('company', $company)->where('is_available_unit', true)->orderBy('order')->get();
        } else {
            $booklets = Booklet::whereNull('desactivated_at')->where('object_type', 'yoga')->where('is_available_unit', true)->orderBy('order')->get();
        }

        // Step 2: Group the booklets by unique keys (type, discipline_id, object_type, company)
        $groupedBooklets = $booklets->groupBy(function($booklet) {
            return $booklet->type . '|' . $booklet->getRawOriginal('discipline_ids') . '|' . $booklet->object_type . '|' . $booklet->company .'|'. $booklet->category;
        });

        $groupedBooklets = $groupedBooklets->unique(function ($item, $key) {
            return $key;
        });

        // Optional: Convert to a more readable format if needed
        $result = $groupedBooklets->mapWithKeys(function($group, $key) {
            [$type, $discipline_ids, $object_type, $company, $category] = explode('|', $key);
            if(($discipline_ids != '[]' && $object_type == 'yoga') && $category == 'general') {
                $ids = explode(',', str_replace(['[', ']', '"'], '', $discipline_ids));
                if($object_type == 'yoga' && $company == 'samadhi' && $category = 'general') {
                    $title = __('Yoga Booklet');
                } else {
                    $title = implode(', ', Yoga::whereIn('id', $ids)->get()->pluck('title')->toArray());
                }
            } elseif($object_type == 'yoga' && $company == 'samadhi' && $category == 'general') {
                $title = __('Yoga Booklet');
            } elseif($object_type == 'yoga' && $company == 'samadhi' && $category == 'enfant/ado') {
                $title = __('Ado/Enfants (LUIGI)');
            } else {
                $title = '';
            }
            if($discipline_ids != '[]') {
                $discipline_ids_array = explode(',', str_replace(['[', ']', '"'], '', $discipline_ids));
                $base = Booklet::where('type', $type)
                    ->where('discipline_ids', $discipline_ids)
                    ->where('object_type', $object_type)
                    ->where('company', $company)
                    ->where('category', $category)
                    ->whereNull('desactivated_at')
                    ->where('is_available_unit', true)
                    ->orderBy('order')
                    ->orderBy('sessions_nb')
                    ->get();
                $bk = $base->map(function($b) {
                        if($b->using_nb == 1) {
                            $used = auth()->user() ? auth()->user()->active_user_booklets->whereIn('booklet_id', $b->id)->count() : 0;

                            if($used >= $b->using_nb) {
                                return;
                            }
                        } else if($b->using_nb) {
                            $used = auth()->user() ? auth()->user()->active_user_booklets->where('booklet_id', $b->id)->count() : 0;

                            if($used >= $b->using_nb) {
                                return;
                            }
                        }
                        return $b;
                    });
            } else {
                $bk = Booklet::where('type', $type)
                    ->where('object_type', $object_type)
                    ->where('company', $company)
                    ->where('category', $category)
                    ->whereNull('desactivated_at')
                    ->where('is_available_unit', true)
                    ->orderBy('order')
                    ->get()
                    ->map(function($b) {
                        if($b->using_nb) {
                            $used = auth()->user() ? auth()->user()->active_user_booklets->where('booklet_id', $b->id)->count() : 0;

                            if($used >= $b->using_nb) {
                                return;
                            }
                        }
                        return $b;
                    });
            }

            //$bk = $bk->whereNotNull();

            if($bk->count()) {
                return [$title => [
                    'title' => $title,
                    'type' => $type,
                    'discipline_ids' => $discipline_ids,
                    'object_type' => $object_type,
                    'company' => $company,
                    'booklets' => $bk,
                    'category' => $category
                ]];
            } else {
                return [];
            }
        });

        return $result;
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

    public function store(int $event_id, int $family_member, int $booklet){
        $booklets_needed = CartRepository::getCartBookletNeeded();
        $booklets_needed_details = CartRepository::getCartBookletNeededDetails();
        $booklets_active = $this->getActiveBooklet();

        if(!Reservation::where('event_id', $event_id)->where('student_id', $family_member)->whereNull('cancelled_at')->first()) {
            $event = Event::find($event_id);
            $discipline = $event->discipline;

            if(get_class($discipline) == 'App\Models\Yoga') {
                $type = 'yoga';
            } else {
                \Sentry\captureMessage("Type de discipline inconnu !");
                return redirect()->back()->with('error', 'Une erreur est survenue lors du paiement : type de discipline inconnu');
            }

            $user_booklet = auth()->user()->active_user_booklets->where('id', $booklet)->first();

            if($event->participants == $event->participants_max) {
                return redirect()->back()->with('error', 'Oops ! Quelqu\'un a été plus rapide : le cours de '. $event->discipline->title .' n\'est plus disponible.');
            }
            if($user_booklet && $user_booklet->sessions_left >= 1) {
                $user_booklet->update([
                    'sessions_left' => $user_booklet->sessions_left - 1,
                    'sessions_used' => $user_booklet->sessions_used + 1
                ]);

                $event->update([
                    'participants' => $event->participants + 1,
                ]);

                auth()->user()->reservation()->create([
                    'discipline_id' => $event->discipline_id,
                    'discipline_type' => $event->discipline_type,
                    'user_booklet_id' => $user_booklet->id,
                    'event_id' => $event_id,
                    'session_id' => $user_booklet->session_id,
                    'has_participated' => 0,
                    'student_id' => $family_member,
                    'debitor_id' => auth()->user()->id,
                    'source' => 'Réservation côté client',
                    'reservation_email_to_prof_sent_at' => now()
                ]);
            } else {
                \Sentry\captureMessage("Problème de paiement !");
                return redirect()->back()->with('error', 'Une erreur est survenue lors du paiement.');
            }
        }

        return redirect()->route('dashboard.history')->with('success', 'Réservation effectuée avec succès !');

        dd('ok');
        if($cart = Cart::where('event_id', $event_id)->where('user_id', auth()->user()->id)->first()) {
            if($cart->status == 'cancel') {
                $cart->update([
                    'status' => 'new'
                ]);
            } else {
                return __('This item has already been added');
            }
        } else {
            Cart::create([
                'event_id' => $event_id,
                'user_id' => auth()->user()->id,
                'status' => 'new',
            ]);
        }
        return 1;
    }

    public function storeSlot($slot_id, $timestamp)
    {
        $slot = Event::find($slot_id);

        $start = Carbon::parse($timestamp);
        $end = clone $start;
        list($hours, $minutes) = explode(':', $slot->discipline->duration);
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
        } else {
            list($hours, $minutes) = explode(':', $event->discipline->duration);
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
                        'start_time' => $end->format('H:i:s'),
                        'source' => 'réservation on client side - cut the start'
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
                        'end_time' => $start->format('H:i:s'),
                        'source' => 'réservation on client side - cut the end'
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
                        'source' => 'réservation on client side - cut the slot in 2 (creation)'
                    ]);
                }

                if($start_extended < $event->start) {
                    $event->delete();
                } else {
                    $event->update([
                        'end' => $start->format('Y-m-d H:i:s'),
                        'end_time' => $start->format('H:i:s'),
                        'source' => 'réservation on client side - cut the slot in 2 (end)'
                    ]);
                }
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
            Reservation::create([
                'discipline_id' => $event->discipline_id,
                'discipline_type' => 'therapie',
                'event_id' => $event->id,
                'student_id' => auth()->user()->id,
                'debitor_id' => auth()->user()->id,
                'paye_prof' => 1,
                'has_participated' => 0,
                'source' => 'frontend - reservation from therapy calendar'
            ]);
        } catch (Exception $e){
            return back()->with('error', __('Could\'nt make the reservation'));
        }
    }

    public function destroyReservation($reservation){
        try{
            $reservation->update([
                'cancelled_at' => now(),
                'deleted_at' => now(),
                'cancelled_by' => auth()->user()->id
            ]);
            if ($reservation->event->discipline_type != "therapie") {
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
