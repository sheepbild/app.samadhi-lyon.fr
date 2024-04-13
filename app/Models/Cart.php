<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $with = ['customer'];
    protected $connection = 'objects';

    public function event(){
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function customer(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
