<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];
    protected $connection = 'objects';

    public function discipline(){
        return $this->belongsTo(Yoga::class, 'discipline_id');
//            ->where('discipline_type', 'yoga');
        // TODO : why this is not working ?
    }

}
