<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $guarded = [];
    protected $connection = 'objects';

    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function yoga(){
        return $this->belongsTo(Yoga::class, 'discipline_id')->where('discipline', 'yoga');
    }

    public function therapie(){
        return $this->belongsTo(Yoga::class, 'discipline_id')->where('discipline', 'therapie');
    }

}
