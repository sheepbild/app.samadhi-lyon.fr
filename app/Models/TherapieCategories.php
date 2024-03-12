<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TherapieCategories extends Model
{
    use HasFactory;
    protected $connection = 'objects';

    public function therapies() {
        return $this->hasMany(Therapies::class, 'categorie_id');
    }
}
