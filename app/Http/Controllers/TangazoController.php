<?php

namespace App\Http\Controllers;

use App\Models\Tangazo;

class TangazoController extends Controller
{
    public function index()
    {
        $matangazo = Tangazo::where(function ($q) {
            $q->whereNull('expiry_date')
              ->orWhere('expiry_date', '>=', now()->toDateString());
        })->latest()->get();

        return view('matangazo', compact('matangazo'));
    }
}