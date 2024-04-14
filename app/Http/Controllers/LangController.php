<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Therapie;

class LangController extends Controller
{
    public function switch()
    {
        $lang = request()->input('lang');

        session(['lang' => strtolower($lang)]);

        return redirect()->back()->with('success', __('Language switched with success'));
    }
}
