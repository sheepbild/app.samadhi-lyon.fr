<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;

class Slot extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $connection = 'objects';


    public function getSlots(Date $start, Date $end, string $interval){
        $allSlots = [];
        //aux that starts the slots time
        $current = $start;
        while($current < $end){
            //Aux variable to save the time slot
            $next = $current;
            //Adds the time of the interval
            $next->add('01:00:00');
            //If the next time is greater than the the end time it finishes the loop
            if($next > $end) break;
            //adds another object to the collection
            $allSlots[] = ['start' => $current, 'end' => $next];

            $current = $next;
        }
        return $allSlots;
    }

}
