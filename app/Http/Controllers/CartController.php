<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Therapie;

class CartController extends Controller
{
    public function cart()
    {
        return view('dashboard.cart');
    }
}
