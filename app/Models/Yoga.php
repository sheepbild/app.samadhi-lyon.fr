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
    protected $with = ['reviews', 'prof', 'tag', 'events'];
    protected $connection = 'objects';

    public function prof() {
        return $this->belongsTo(User::class, 'prof_id');
    }

    public function professionnel() {
        return $this->belongsTo(Professionnel::class, 'professionnel_id');
    }
    public function avis() {
        return $this->hasMany(Avis::class, 'discipline_id')->where('discipline', 'yoga');
    }
    public function reviews()
    {
        return $this->hasMany(Review::class, 'discipline_id')->where('discipline', 'yoga');
    }

    //Events
    public function events() {
        return $this->hasMany(Event::class, 'discipline_id')
            ->where('discipline_type', 'yoga')
            ->where('start', '>=', now())
            ->orderBy('start_time');
    }

//    public function getNextEvent(){
//        return $this->events()->getQuery()->where('start', '>=', now())->orderBy('start_time');
//    }

    public function getAvisActiveAttribute() {
        return $this->avis->where('is_active', 1);
    }

    public function getAgeAttribute() {
        $date = new DateTime($this->updated_at);
        $now = new DateTime();
        $interval = $now->diff($date);
        return $interval->format('%a') .' jours';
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
