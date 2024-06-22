<?php

namespace App\Repositories;


class EventRepository {
    public static function generate_calendar($allEvents) {
        $events = [];
        foreach ($allEvents as $event){
            $places = $event->participants_max-$event->participants;

            //If there's no one logged in, then the cart is null (Yoga)
            $cart = (auth()->user()) ? auth()->user()->allCarts->where('event_id', $event->id)->first() : null;

            //If there's no one logged in then the reservation is null (Therapie)
            if ($event->discipline_type == 'therapie'){
                $reservation = (auth()->user()) ? auth()->user()->reservation->where('event_id', $event->id)->first() : null;
                if ($reservation == null) continue;
            }

            $is_active = !($event->start < now()->format('Y-m-d H:i:s') || ($cart && $cart->status != 'cancel')  || $places < 1);

            $status = optional($cart)->status;
            $is_grey = ($event->start < now()->format('Y-m-d H:i:s') || $places < 1);
            $color = random_int(0, 1) == 1 ? '#855d55' : '#BAC5C7';
            $light_color = random_int(0, 1) == 1 ? '#D1E3E6' : '#E3CCC8';

            $bg_color = $is_grey ? $light_color : $color;

            $events[] = [
                'id' => $event->id,
                'title' => optional($event->discipline)->title,
                'discipline_type' => $event->discipline_type,
                'start' => $event->start,
                'start_datetime' => $event->start,
                'end' => $event->end,
                'end_datetime' => $event->end,
                'duration_class' => ($event->discipline_type == 'yoga') ? optional($event->discipline)->duration : optional($event->discipline)->duree_seance,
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
                'borderColor' => $bg_color,
                'backgroundColor' => $bg_color
            ];
        }

        return $events;
    }
}
