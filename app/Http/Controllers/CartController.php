<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Therapie;

class CartController extends Controller
{
    public function cart() // ID of the yoga course
    {
        // add it into a new cart
        // 3 yoga courses
        // 1 workshop
        return view('dashboard.cart');
    }
}
