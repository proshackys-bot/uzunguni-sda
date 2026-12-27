<?php

namespace App\Http\Controllers;

use App\Models\Fungu;
use App\Models\Tangazo;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $fungu = Fungu::whereDate('date', now()->toDateString())->first()
                 ?? Fungu::latest('date')->first();

        $latestTangazo = Tangazo::latest()->first();
        
        // Hii inasuluhisha error ya Undefined variable $matangazo
        $matangazo = Tangazo::latest()->take(3)->get(); 

        return view('welcome', compact('fungu', 'latestTangazo', 'matangazo'));
    }
}