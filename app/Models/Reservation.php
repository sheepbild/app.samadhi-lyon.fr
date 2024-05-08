<?php

namespace App\Models;

use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Database\Eloquent\SoftDeletes;

class Reservation extends Pivot
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];
    protected $connection = 'objects';
    protected $table = 'reservations';

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(User::class, 'student_id');
    }

    public function user_booklet(): BelongsTo
    {
        return $this->belongsTo(UserBooklet::class, 'user_booklet_id');
    }

    public function yoga(): BelongsTo
    {
        return $this->belongsTo(Yoga::class, 'id_discipline')
            ->where('discipline_type', '=', 'yoga');
    }

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class, 'id_discipline')
            ->where('discipline_type', '=', 'workshop');
    }

    public function training(): BelongsTo
    {
        return $this->belongsTo(Training::class, 'id_discipline')
            ->where('discipline_type', '=', 'training');
    }
}
