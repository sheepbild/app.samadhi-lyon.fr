<?php

namespace App\Models;

use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Booklet extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $guarded = [];
    protected $connection = 'objects';
    protected $table = 'booklets';

    protected $casts = [
        'discipline_ids' => 'array',
    ];

    public function getDiscountAttribute() {
        if($bd = BookletDiscount::where('discipline_type', $this->object_type)->where('company', $this->company)->first()) {
            return $bd;
        } else {
            return null;
        }
    }

    public function getPriceTtcAvecDiscountAttribute() {
        if($bd = $this->discount) {
            return $this->price_ttc - ($this->price_ttc * $bd->discount_percent / 100);
        } else {
            return $this->price_ttc;
        }
    }

    public function users() {
        return $this->belongsToMany(
            User::class,
            "user_booklets",
            'booklet_id',
            'user_id'
        );
    }

    public function users_active() {
        return $this->belongsToMany(
            User::class,
            "user_booklets",
            'booklet_id',
            'user_id'
        )->where('sessions_used', '<', $this->sessions_nb);
    }

    public function scopeAvailableForSubscription($query) {
        return $query->where('is_available_subscription', true)
                    ->whereNull('desactivated_at');
    }
}
