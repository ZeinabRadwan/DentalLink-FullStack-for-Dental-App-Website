<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class LegalController extends Controller
{
    public function terms(): View
    {
        return view('store.legal.terms', [
            'title' => __('Terms & Conditions'),
        ]);
    }
}
