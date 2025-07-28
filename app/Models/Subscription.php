<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subscription extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];
    protected $connection = 'objects';
    protected $table = 'subscriptions';

    protected $casts = [
        'next_billing_date' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function booklet(): BelongsTo
    {
        return $this->belongsTo(Booklet::class, 'booklet_id');
    }

    public function subscriptionPlan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'subscription_plan_id');
    }

    public function getPriceHtAttribute()
    {
        return $this->price_ttc / (1 + ($this->tva_percent / 100));
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    public function cancel(): bool
    {
        $this->update([
            'status' => 'cancelled',
            'cancelled_at' => now(),
        ]);

        return true;
    }

    public function calculateBookletExpiryDate(Carbon $createdAt): Carbon
    {
        $booklet = $this->subscriptionPlan->booklet;
        if ($booklet->validity_period === 'months') {
            return $createdAt->copy()->addMonths($booklet->validity_numero);
        } elseif ($booklet->validity_period === 'years') {
            return $createdAt->copy()->addYears($booklet->validity_numero);
        } elseif ($booklet->validity_period === 'days') {
            return $createdAt->copy()->addDays($booklet->validity_numero);
        }
        
        // Default fallback
        return $createdAt->copy()->addMonths($booklet->validity_numero);
    }

    public function getStripeSecretKey(): string
    {
        return $this->company === 'samadhi' 
            ? env('STRIPE_SECRET_SAMADHI')
            : env('STRIPE_SECRET_CP');
    }
}
