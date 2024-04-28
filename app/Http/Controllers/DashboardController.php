<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Therapie;

class DashboardController extends Controller
{
    public function account()
    {
        return view('dashboard.account');
    }

    public function orders()
    {
        return view('dashboard.orders');
    }
}
