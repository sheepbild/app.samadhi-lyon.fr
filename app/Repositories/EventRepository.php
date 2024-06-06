<?php

namespace App\Repositories;


class EventRepository {
    public static function generate_calendar($allEvents) {
        $events = [];
        foreach ($allEvents as $event){
            $places = $event->participants_max-$event->participants;
            //If there's no one logged in, then the cart is null
            $cart = (auth()->user()) ? auth()->user()->allCarts->where('event_id', $event->id)->first() : null;
            $is_active = !($event->start < now()->format('Y-m-d H:i:s') || $cart || $places < 1);
            $is_grey = ($event->start < now()->format('Y-m-d H:i:s') || $places < 1);

            $bg_color = $is_grey ? optional($event->discipline)->light_color : optional($event->discipline)->color;
            $status = optional($cart)->status;

            $events[] = [
                'id' => $event->id,
                'title' => optional($event->discipline)->title,
                'discipline_type' => $event->discipline_type,
                'start' => $event->start,
                'start_datetime' => $event->start,
                'end' => $event->end,
                'end_datetime' => $event->end,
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
