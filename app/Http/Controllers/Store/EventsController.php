<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\HomeEvent;
use Illuminate\View\View;

class EventsController extends Controller
{
    public function index(): View
    {
        $events = HomeEvent::active()->ordered()->get();

        return view('store.events.index', compact('events'));
    }
}
