<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    protected $connection = 'objects';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function yogas() {
        return $this->hasMany(Yoga::class, 'prof_id');
    }

    public function therapies() {
        return $this->hasMany(Therapie::class, 'prof_id');
    }

    public function pendingCarts() {
        return $this->hasMany(Cart::class, 'user_id');
    }

    public function booklets() {
        return $this->belongsToMany(
            Booklet::class,
            "user_booklets",
            'user_id',
            'booklet_id'
        )->where('sessions_left','>' ,0);
    }

    public function userBooklets() {
        return $this->belongsTo(UserBooklet::class, 'user_id');
    }
}
