<?php

namespace App\Models;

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

    public function getExpiredAtAttribute()
    {
        if($this->booklet->validity_period == 'years') {
            return $this->created_at->addYears($this->booklet->validity_numero);
        } elseif($this->booklet->validity_period == 'months') {
            return $this->created_at->addMonths($this->booklet->validity_numero);
        } elseif($this->booklet->validity_period == 'days') {
            return $this->created_at->addDays($this->booklet->validity_numero);
        } elseif($this->booklet->validity_period == 'weeks') {
            return $this->created_at->addWeeks($this->booklet->validity_numero);
        }
    }
}
