<?php

namespace App\Repositories;


use App\Models\Booklet;
use App\Models\Event;
use App\Models\Reservation;
use DateTime;
use Exception;
use Illuminate\Support\Carbon;

class EventRepository {
    public static function get_event_title($event) {
        if($event->discipline_type == 'therapie') {
            $title = $event->discipline->title .' avec '. optional($event->prof)->name;
        } elseif($event->discipline_type == 'slot') {
            if($event->start < now()) {
                return null;
            } else {
                $title = $event->discipline->title .' (créneau libre)';
            }
        } elseif($event->discipline_type == 'yoga') {
            if($event->start < now()) {
                $title = $event->discipline->title .' (terminé) ';
            } else {
                $title = $event->discipline->title;
            }
            $title .= ' ('. $event->participants .'/'. $event->participants_max .')';
        }
        if($event->prof) {
            $title .= ' par '. $event->prof->name;
        }
        if($event->cancelled_at) {
            $title .= ' [ANNULÉ]';
        }

        return $title;
    }

    public static function generate_calendar($allEvents) {
        $events = [];
        foreach ($allEvents as $event){
            $is_hidden = false;
            $places = $event->participants_max-$event->participants;
            $url = '';

            //If there's no one logged in, then the cart is null (Yoga)
            $cart = (auth()->user()) ? auth()->user()->allCarts->where('event_id', $event->id)->first() : null;

            //If there's no one logged in then the reservation is null (Therapie)
            if ($event->discipline_type == 'therapie'){
                $reservation = (auth()->user()) ? auth()->user()->reservation->where('event_id', $event->id)->first() : null;
                if ($reservation == null) continue;
            }

            //Create a url to access the event
            switch($event->discipline_type){
                case 'yoga':
                    $url = '/yoga_classes/' . $event->discipline_id;
                    break;
                case 'training':
                    $url = '/trainings/' . $event->discipline_id;
                    break;
                case 'workshop':
                    $url = '/workshops/' . $event->discipline_id;
                    break;
                default: //this is for therapies or slots
                    $url = '/therapies/' . $event->discipline_id;
                    break;
            }

            if($event->discipline_type == 'slot') {
                $is_active = $event->end >= now();
                $is_hidden = !$is_active;
            } else {
                $is_active =
                    !(
                        ($cart && $cart->status != 'cancel') || $places < 1 || $event->end <= now() || $event->cancelled_at
                    );
            }

            if(Reservation::where('event_id', $event->id)->where('student_id', optional(auth()->user())->id)->whereNull('cancelled_at')->first()) {
                $status = 'delivered';
            } else {
                $status = optional($cart)->status;
            }
            $is_grey = ($event->start < now()->format('Y-m-d H:i:s') || $places < 1);
            if($event->discipline_type == 'slot') {
                $color = '#D3D3D3';
                $light_color = '#D3D3D3';
            } else {
                //$color = random_int(0, 1) == 1 ? '#855d55' : '#BAC5C7';
                $color = '#855d55';
                //$light_color = random_int(0, 1) == 1 ? '#D1E3E6' : '#E3CCC8';
                $light_color = '#E3CCC8';
            }
            if($event->cancelled_at) {
                $color = '#9B9B9B';
                $light_color = '#9B9B9B';
            }

            $bg_color = $is_grey ? $light_color : $color;

            $title = optional($event->discipline)->title;
            if($event->cancelled_at) {
                $title .= ' [ANNULÉ]';
            }

            if(!$is_hidden) {
                $events[] = [
                    'id' => $event->id,
                    'title' => self::get_event_title($event),
                    'discipline_type' => $event->discipline_type,
                    'start' => $event->start,
                    'start_datetime' => $event->start,
                    'end' => $event->end,
                    'end_datetime' => $event->end,
                    'duration_class' => str_replace(':', 'h', $event->discipline->duration),
                    'pause' => ($event->discipline_type == 'yoga') ? null : optional($event->discipline)->pause,
                    'participants_max' => $event->participants_max,
                    'participants' => $event->participants,
                    'places' => $places,
                    'start_time' => $event->start_time,
                    'end_time' => $event->end_time,
                    'display' => 'block',
                    'status' => $status,
                    'is_active' => $is_active,
                    'text_color' => optional($event->discipline)->text_color,
                    'class_url' => $url,
                    'borderColor' => $bg_color,
                    'backgroundColor' => $bg_color
                ];
            }
        }
        return $events;
    }

    function generateSlots(Event $event) {
        $timeSlots = [];
        $currentDateTime = Carbon::parse($event->start);
        $endDateTime = Carbon::parse($event->end);
        list($hours, $minutes) = explode(':', $event->discipline->duration);

        // Adjust end time to allow for the final slot
        $endTimestamp = $endDateTime->subHours($hours)->subMinutes($minutes)->timestamp;

        while ($currentDateTime->timestamp <= $endTimestamp) {
            $formattedDateTime = $currentDateTime->toDateTimeString();
            $endSessionDateTime = $currentDateTime->copy()->addHours($hours)->addMinutes($minutes);
            $formattedEndTime = $endSessionDateTime->format('H:i');
            $formattedTime = $currentDateTime->format('H:i');

            $timeSlots[$formattedDateTime] = 'de ' . $formattedTime . ' à ' . $formattedEndTime;

            $currentDateTime->addMinutes(30); // Move to the next 30-minute interval
        }

        return $timeSlots;
    }

    function generateCart(Event $event) {
        if($user = auth()->user()) {
            $family = $user->family_members->pluck('name', 'id')->toArray();
            $family[$user->id] = $user->name;
        } else {
            $family = [];
        }

        $family_select = '<p style="padding:10px 0 10px 0"><label for="family_member_swal">Pour qui souhaitez-vous réserver ?</label></p><select id="family_member_swal" name="family_member_swal" class="swal2-select" style="width:100%; margin:0 !important;">';

        foreach($family as $id=>$member) {
            $family_select .= '<option value="'. $id .'">'. $member .'</option>';
        }
        $family_select .= '</select>';

        $booklet_ids = Booklet::whereJsonContains('discipline_ids', strval($event->discipline_id))->get()->pluck('id')->toArray();

        if($user) {
            $booklets_active = auth()->user()->active_user_booklets->whereIn('booklet_id', $booklet_ids)
                ->mapWithKeys(function($booklet) {
                    return [$booklet->id => $booklet->booklet->title];
                })->toArray();
        } else {
            $booklets_active = [];
        }

        $booklet_select = '<p style="padding:10px 0 10px 0"><label for="booklet_swal">Quel carnet d\'offre souhaitez-vous utiliser ?</label></p><select name="booklet_swal" class="swal2-select" id="booklet_swal" style="width:100%; margin:0 !important;">';
        foreach($booklets_active as $id=>$booklet) {
            $booklet_select .= '<option value="'. $id .'">'. $booklet .'</option>';
        }
        $booklet_select .= '</select>';

        return [$family_select, $booklet_select, count($booklets_active)];
    }

    public static function time_difference(string $eventStart){
        // Check the difference in date between the start of an event and the current time
        $start = date_create($eventStart);
        $now =  date_create();
        // Calculate the time difference
        $timeDifference = date_diff($now,$start);
        // Turn the difference into hours
        $differenceHours =  $timeDifference->days * 24 + $timeDifference->h + ($timeDifference->i / 60);
        // if the event has past then make it negative
        if($start < $now){
            $differenceHours = - $differenceHours;
        }
        return $differenceHours;
    }
}
