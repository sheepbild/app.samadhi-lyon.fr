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
    protected $with = [];
    protected $connection = 'objects';

    public function discipline(){
        return $this->belongsTo(Yoga::class, 'discipline_id');
        // TODO : why this is not working ?
    }

    public function yoga(){
        return $this->belongsTo(Yoga::class, 'discipline_id');
//            ->where('discipline_type','yoga');
    }

    public function workshop(){
        return $this->belongsTo(Workshop::class, 'discipline_id');
//            ->where('discipline_type','workshop');
    }

    public function training(){
        return $this->belongsTo(Training::class, 'discipline_id');
//            ->where('discipline_type','training');
    }
}
