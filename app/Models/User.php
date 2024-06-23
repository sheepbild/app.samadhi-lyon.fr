<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use DateTime;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
//use Laravel\Cashier\Billable;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles; //Billable;
    protected $connection = 'objects';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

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
        return $this->hasMany(Cart::class, 'user_id')->where('status', 'new');
    }

    public function allCarts(){
        return $this->hasMany(Cart::class, 'user_id');
    }

    public function user_booklets() {
        return $this->hasMany(UserBooklet::class, 'user_id');
    }

    public function getExpiredAtAttribute()
    {
        if($this->booklet->validity_period == 'years') {
            return $this->paid_at->addYears($this->booklet->validity_numero);
        } elseif($this->booklet->validity_period == 'months') {
            return $this->paid_at->addMonths($this->booklet->validity_numero);
        } elseif($this->booklet->validity_period == 'days') {
            return $this->paid_at->addDays($this->booklet->validity_numero);
        } elseif($this->booklet->validity_period == 'weeks') {
            return $this->paid_at->addWeeks($this->booklet->validity_numero);
        }
    }

    public function reservation(){
        return $this->hasMany(Reservation::class, 'student_id');
    }

    public function booklets() {
        return $this->belongsToMany(
            Booklet::class,
            "user_booklets",
            'user_id',
            'booklet_id'
        )->where('sessions_left','>' ,0)
            ->where('user_booklets.validity_numero','>', 0);
    }

    public function reservations() {
        return $this->belongsToMany(
            Event::class,
            "reservations",
            'student_id',
            'event_id'
        );
    }

    public function slots(){
        return $this->hasMany(Slot::class, 'user_id');
    }

    public function getNextEventAttribute(){
        return $this->events->where('start', '>=', now())
            ->sortBy('start_time')
            ->take(1);
    }

    public function family() {
        return $this->belongsToMany(
            User::class,
            "family",
            'owner_id',
            'user_id'
        )->withPivot('relation');
    }

    public function getAgeAttribute() {
        $date = new DateTime($this->birth_date);
        $now = new DateTime();
        $interval = $now->diff($date);
        return $interval->y;
    }

    //Getting both the information from Userbooklet table and Booklet table in one collection
    public function getBooklets(){
        $booklets = auth()->user()->booklets;
        $userBooklets =  UserBooklet::where([
            ['user_id', '=', auth()->user()->id],
            ['sessions_left', '>', 0]
        ])->get();

        for ($i = 0; $i < count($booklets); $i++) {
            $booklets->get($i)->userBooklet = $userBooklets->get($i);
        }

        return $booklets;
    }
}
