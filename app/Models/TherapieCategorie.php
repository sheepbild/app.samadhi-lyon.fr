<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class TherapieCategorie extends Model
{
    use HasFactory;
    protected $connection = 'objects';

    public function therapies() {
        return $this->hasMany(Therapie::class, 'categorie_id')->whereNull('desactivated_at');
    }
}
