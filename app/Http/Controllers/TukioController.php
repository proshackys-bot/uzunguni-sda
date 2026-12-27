<?php

namespace App\Http\Controllers;

use App\Models\Tukio;

class TukioController extends Controller
{
    public function index()
    {
        $tukio = Tukio::orderBy('event_date')->get();
        return view('calendar', compact('tukio'));
    }
}