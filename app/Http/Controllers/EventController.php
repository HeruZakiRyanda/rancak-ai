<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{
    public function index()
    {
        $events = Event::query()
            ->orderBy('id')
            ->get();

        return view('pages.event.index', [
            'events' => $events,
        ]);
    }
}
