<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Setting;

class EventsPublicController extends Controller
{
    public function index()
    {
        $events = Event::orderBy('event_date', 'desc')->paginate(12);
        $settings = Setting::first();

        return view('public.events', compact('events', 'settings'));
    }
}
