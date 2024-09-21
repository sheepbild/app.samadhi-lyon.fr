<?php

namespace App\Models;

use DateTime;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Yoga extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];
    protected $with = ['prof', 'events'];
    protected $connection = 'objects';

    public function prof() {
        return $this->belongsTo(User::class, 'prof_id');
    }
//    public function avis() {
//        return $this->hasMany(Avis::class, 'discipline_id')
//            ->where('discipline', 'yoga');
//    }
    public function reviews()
    {
        return $this->hasMany(Review::class, 'discipline_id')
            ->where('discipline', 'yoga')
            ->where('is_active', '=', 1);
    }

    //Events
    public function events() {
        return $this->hasMany(Event::class, 'discipline_id')
            ->where('discipline_type', 'yoga');
    }

    //Reservations
    public function reservations() {
        return $this->hasMany(Reservation::class, 'discipline_id')
            ->where('discipline_type', 'yoga');
    }

    public function getBookletsAttribute() {
        return Booklet::whereJsonContains('discipline_ids', strval($this->id))->where('object_type', 'yoga')->get();
    }

    public function getIsNewAttribute() {
        return $this->created_at->diffInDays(now()) < 120;
    }

    public function getIsHotAttribute() {
        return $this->auto_following_events >= 5;
    }

    public function getIsTrendAttribute() {
        return $this->auto_following_participants >= 20;
    }

    public function getAvisActiveAttribute() {
        return $this->reviews->where('is_active', 1);
    }

    public function getAgeAttribute() {
        $date = new DateTime($this->updated_at);
        $now = new DateTime();
        $interval = $now->diff($date);
        return $interval->format('%a') .' jours';
    }

    public function getNextEventAttribute(){
        return $this->events->where('start', '>=', now())
            ->sortBy('start')
                ->take(1);
    }

    public function getFollowingEventsAttribute(){
        return $this->events->where('start', '>=', now())
            ->sortBy('start');
    }

    public function tag() {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany(
            Tag::class,
            "entite_tags",
            'entite_id',
            'tag_id'
        )->where('entite', 'yoga');
    }

    public function icone() {
        return $this->belongsTo(Icone::class, 'icon_id');
    }

}
