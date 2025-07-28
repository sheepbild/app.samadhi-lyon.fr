<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Professionnels extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];
    protected $connection = 'objects';

    public function yoga() {
        return $this->hasMany(Yoga::class);
    }
}
