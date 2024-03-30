<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Therapies;

class DashboardController extends Controller
{
    public function account()
    {
        return view('dashboard.account');
    }
}
