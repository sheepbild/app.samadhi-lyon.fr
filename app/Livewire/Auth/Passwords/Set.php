<?php

namespace App\Livewire\Auth\Passwords;

use App\Models\User;
use App\Providers\RouteServiceProvider;
use Livewire\Component;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;

class Set extends Component
{
    /** @var string */
    public $token;

    /** @var string */
    public $password;

    public $user;

    /** @var string */
    public $passwordConfirmation;

    public function mount($token)
    {
        $this->token = $token;
        $this->user = User::where('reset_password_hash', $this->token)->first();
        if(!$this->user) {
            return abort('404', 'La page demandée n\'existe pas.');
        }
        activity()
            ->performedOn($this->user)
            ->causedBy($this->user)
            ->withProperties(['accès à la vue' => 'oui'])
            ->log('Initialisation du mot de passe');
    }

    public function setPassword()
    {
        $this->validate([
            'password' => 'required|min:8|same:passwordConfirmation',
        ]);

        $user = $this->user;

        $password = $this->password;

        $this->password = Hash::make($password);

        $user->update([
            'password' => $this->password,
        ]);

        $user->setRememberToken(Str::random(60));
        $user->save();

        event(new PasswordReset($user));

        $this->guard()->login($user);

        session()->flash('success', 'Mot de passe défini avec succès. Bienvenue sur votre espace Samadhi.');

        return redirect(route('home'));
    }

    /**
     * Get the broker to be used during password reset.
     *
     * @return \Illuminate\Contracts\Auth\PasswordBroker
     */
    public function broker()
    {
        return Password::broker();
    }

    /**
     * Get the guard to be used during password reset.
     *
     * @return \Illuminate\Contracts\Auth\StatefulGuard
     */
    protected function guard()
    {
        return Auth::guard();
    }

    public function render()
    {
        return view('livewire.auth.passwords.set')->extends('layouts.auth');
    }
}
