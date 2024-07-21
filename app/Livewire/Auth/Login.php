<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Repositories\CartRepository;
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

    public $add_to_cart;

    protected $rules = [
        'email' => ['required', 'email'],
        'password' => ['required'],
    ];

    public function mount() {
        $this->add_to_cart = request()->input('add_to_cart');
    }

    public function authenticate()
    {
        $this->validate();

        if($user = User::where('email', $this->email)->first()) {
            if(!$user->password || $user->password == '') {
                $this->addError('password_not_defined', 'Votre mot de passe n\'a pas encore été défini. Cliquez sur "Mot de passe oublié ?" ci-dessous pour en définir un nouveau.');
            } else {
                if (!Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
                    $this->addError('email', trans('auth.failed'));

                    return;
                }


                if($this->add_to_cart) {
                    $repo = new CartRepository();
                    $repo->add_to_cart($this->add_to_cart);

                    session()->flash('success', 'Réservation ajoutée au panier. Confirmez votre choix dès maintenant !');
                }

                return redirect()->intended(route('dashboard.account'));
            }
        }
    }

    public function render()
    {
        return view('livewire.auth.login')->extends('layouts.auth');
    }
}
