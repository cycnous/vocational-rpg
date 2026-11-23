<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;

class AdminEventController extends Controller
{
    public function index()
    {
        $events = Event::get();
        // $options = Event::with('options')->orderByDesc('id')->paginate(20);
        return view('admin.events.index', compact('events'));
    }
}
