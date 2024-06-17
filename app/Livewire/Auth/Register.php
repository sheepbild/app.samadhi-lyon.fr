<?php

namespace App\Livewire\Auth;

use App\Providers\RouteServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;
use Livewire\Component;

class Register extends Component
{
    /** @var string */
    public $first_name = '';

    /** @var string */
    public $last_name = '';

    /** @var string */
    public $phone = '';

    /** @var string */
    public $email = '';

    /** @var string */
    public $password = '';

    /** @var string */
    public $passwordConfirmation = '';

    /** @var string */
    public $is_newsletter = true;

    public function register()
    {
        $this->validate([
            'first_name' => ['required'],
            'last_name' => ['required'],
            'phone' => ['required'],
            'is_newsletter' => ['nullable'],
            'email' => ['required', 'email', 'unique:objects.users'],
            'password' => ['required', 'min:8', 'same:passwordConfirmation'],
        ]);

        $user = User::create([
            'email' => $this->email,
            'tel' => $this->phone,
            'name' => $this->last_name .' '. $this->first_name,
            'first_name' => $this->first_name,
            'last_name' => $this->last_name,
            'is_newsletter' => $this->is_newsletter,
            'password' => Hash::make($this->password),
            'source_creation' => 'app.samadhi',
        ]);

        event(new Registered($user));

        Auth::login($user, true);

        return redirect()->intended(route('dashboard.account'))->with('success', __('Account successfully created'));
    }

    public function render()
    {
        return view('livewire.auth.register')->extends('layouts.auth');
    }
}
