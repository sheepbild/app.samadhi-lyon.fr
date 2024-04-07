<?php

namespace App\Models;

use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Therapies extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];
    protected $connection = 'objects';
    protected $with = ['therapie_categories', 'reviews', 'prof', 'events', 'tag'];

    public function professionnel()
    {
        return $this->belongsTo(Professionnel::class, 'professionnel_id');
    }

    public function therapie_categories()
    {
        return $this->belongsTo(TherapieCategories::class, 'categorie_id');
    }

    public function prof() {
        return $this->belongsTo(User::class, 'prof_id');
    }

    public function reviews()
    {
        return $this->hasMany(Review::class, 'discipline_id')->where('discipline', 'therapie');
    }

    public function events() {
        return $this->hasMany(Event::class, 'discipline_id')
            ->where('discipline_type', 'therapie')
            ->where('start', '>=', now())
            ->orderBy('start_time');
    }

    public function tag() {
        $database = $this->getConnection()->getDatabaseName();
        return $this->belongsToMany(
            Tag::class,
            "entite_tags",
            'entite_id',
            'tag_id'
        )->where('entite', 'therapie');
    }
}
