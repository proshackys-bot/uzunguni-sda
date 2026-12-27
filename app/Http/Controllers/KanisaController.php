<?php

namespace App\Http\Controllers;

use App\Models\Ombi;
use App\Models\Tangazo;
use Illuminate\Http\Request;

class KanisaController extends Controller
{
    public function mwanzo()
    {
        return view('mwanzo');
    }

    public function biblia()
    {
        return view('biblia');
    }

    public function maombi()
    {
        return view('maombi');
    }

    public function hifadhiOmbi(Request $request)
    {
        $validated = $request->validate([
            'jina' => ['nullable', 'string', 'max:120'],
            'simu' => ['nullable', 'string', 'max:40'],
            'ombi' => ['required', 'string', 'max:2000'],
        ]);

        Ombi::create($validated);

        return redirect('/maombi#tuma-ombi')
            ->with('status', 'Asante! Ombi lako la maombi limepokelewa na litaombewa.');
    }

    public function matangazo()
    {
        $matangazo = Tangazo::where('imechapishwa', true)
            ->orderByDesc('muhimu')
            ->latest()
            ->get();

        return view('matangazo', compact('matangazo'));
    }
}
