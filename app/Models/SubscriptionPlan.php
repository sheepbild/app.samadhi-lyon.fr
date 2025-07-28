<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SubscriptionPlan extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = [];
    protected $connection = 'objects';
    protected $table = 'subscription_plans';

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function booklet(): BelongsTo
    {
        return $this->belongsTo(Booklet::class, 'booklet_id');
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'subscription_plan_id');
    }

    public function activeSubscriptions(): HasMany
    {
        return $this->subscriptions()->where('status', 'active');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeForCompany($query, $company)
    {
        return $query->where('company', $company);
    }

    public function getPriceHtAttribute()
    {
        return $this->price_ttc / (1 + ($this->tva_percent / 100));
    }

    public function getStripeSecretKey(): string
    {
        return $this->company === 'samadhi' 
            ? env('STRIPE_SECRET_SAMADHI')
            : env('STRIPE_SECRET_CP');
    }

    public function isAvailable(): bool
    {
        return $this->is_active && !$this->deleted_at;
    }
}