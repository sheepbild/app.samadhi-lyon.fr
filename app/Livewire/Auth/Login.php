<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Login extends Component
{
    /** @var string */
    public $email = '';

    /** @var string */
    public $password = '';

    /** @var bool */
    public $remember = false;

    /** @var bool */
    public $isLoginClicked = false;

    protected $rules = [
        'email' => ['required', 'email'],
        'password' => ['required'],
    ];

    public function authenticate()
    {
        $this->validate(); // Validate inputs based on defined rules

        $user = User::where('email', $this->email)->first();

        // Check if user exists and password is set
        if (!$user || !$user->password) {
            $this->addError('password_not_defined', 'Votre mot de passe n\'a pas encore été défini. Cliquez sur "Mot de passe oublié ?" ci-dessous pour en définir un nouveau.');
            $this->isLoginClicked = false; // Re-enable the button if there's an error
            return;
        }

        // Attempt to authenticate the user
        if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            $this->addError('email', trans('auth.failed'));
            $this->isLoginClicked = false; // Re-enable the button if login fails
            return;
        }

        // Authentication successful, redirect to dashboard
        return redirect()->intended(route('dashboard.account'));
    }

    public function render()
    {
        return view('livewire.auth.login')->extends('layouts.auth');
    }
}
