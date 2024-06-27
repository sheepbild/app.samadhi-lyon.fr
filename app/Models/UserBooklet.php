<?php

namespace App\Models;

use Carbon\Carbon;
use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class UserBooklet extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];
    protected $connection = 'objects';
    protected $table = 'user_booklets';

    public function payment_mode(): BelongsTo
    {
        return $this->belongsTo(PaymentMode::class, 'payment_mode_id');
    }

    public function booklet(): BelongsTo
    {
        return $this->belongsTo(Booklet::class, 'booklet_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getPriceHtAttribute()
    {
        return $this->price_ttc/(1+($this->tva_percent/100));
    }

    public function calculate_expired_at()
    {
        $paid_at = Carbon::parse($this->paid_at);
        if($this->booklet->validity_period == 'years') {
            return $paid_at->addYears($this->booklet->validity_numero)->format('Y-m-d');
        } elseif($this->booklet->validity_period == 'months') {
            return $paid_at->addMonths($this->booklet->validity_numero)->format('Y-m-d');
        } elseif($this->booklet->validity_period == 'days') {
            return $paid_at->addDays($this->booklet->validity_numero)->format('Y-m-d');
        } elseif($this->booklet->validity_period == 'weeks') {
            return $paid_at->addWeeks($this->booklet->validity_numero)->format('Y-m-d');
        }
    }
}
