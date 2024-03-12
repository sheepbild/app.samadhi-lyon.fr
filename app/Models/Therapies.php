<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Therapies extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];
    protected $connection = 'objects';
    protected $with = ['therapie_categories', 'professionnel'];

    public function professionnel()
    {
        return $this->belongsTo(Professionnel::class, 'professionnel_id');
    }
    public function therapie_categories()
    {
        return $this->belongsTo(TherapieCategories::class, 'categorie_id');
    }

}
