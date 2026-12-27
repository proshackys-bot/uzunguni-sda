<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fungu;
use App\Models\Tangazo;
use App\Models\Ombi;
use App\Models\Tukio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    // ============ DASHBOARD ============
    public function index()
    {
        $counts = [
            'fungu' => Fungu::count(),
            'matangazo' => Tangazo::count(),
            'maombi' => Ombi::count(),
            'matukio' => Tukio::count(),
        ];

        $matangazo = Tangazo::latest()->take(5)->get();
        $maombi = Ombi::latest()->take(5)->get();
        $fungu = Fungu::latest('date')->take(5)->get();
        $tukio = Tukio::orderBy('event_date')->take(5)->get();

        return view('admin.dashboard', compact('counts', 'matangazo', 'maombi', 'fungu', 'tukio'));
    }

    // ============ FUNGU (MOJA TU) ============
    public function funguIndex()
    {
        $fungu = Fungu::latest('date')->first();
        return view('admin.fungu', compact('fungu'));
    }

    public function storeFungu(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'verse' => 'required|string',
            'date' => 'required|date',
        ]);

        // Futa zote za zamani, weka moja mpya (single record)
        Fungu::query()->delete();
        Fungu::create($validated);

        return back()->with('success', 'Fungu la siku limewekwa.');
    }

    public function destroyFungu(Fungu $fungu)
    {
        $fungu->delete();
        return back()->with('success', 'Fungu limefutwa.');
    }

    // ============ TANGAZO ============
    public function tangazoIndex()
    {
        $matangazo = Tangazo::latest()->get();
        return view('admin.tangazo', compact('matangazo'));
    }

    public function storeTangazo(Request $request)
    {
        $validated = $request->validate([
            'title' => 'nullable|string|max:255',
            'content' => 'nullable|string',
            'expiry_date' => 'nullable|date',
            'image' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('tangazo', 'public');
        }

        if (empty($validated['title']) && empty($validated['content']) && empty($validated['image'])) {
            return back()->withErrors(['title' => 'Weka angalau picha au maandishi.'])->withInput();
        }

        Tangazo::create($validated);
        return back()->with('success', 'Tangazo limepandishwa.');
    }

    public function destroyTangazo(Tangazo $tangazo)
    {
        $tangazo->delete();
        return back()->with('success', 'Tangazo limefutwa.');
    }

    // ============ MAOMBI ============
    public function maombiIndex()
    {
        $maombi = Ombi::latest()->get();
        return view('admin.maombi', compact('maombi'));
    }

    public function destroyOmbi(Ombi $ombi)
    {
        $ombi->delete();
        return back()->with('success', 'Ombi limefutwa.');
    }

    // ============ TUKIO ============
    public function tukioIndex()
    {
        $tukio = Tukio::orderBy('event_date')->get();
        return view('admin.tukio', compact('tukio'));
    }

    public function storeTukio(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'event_date' => 'required|date',
        ]);
        Tukio::create($validated);
        return back()->with('success', 'Tukio limeongezwa.');
    }

    public function destroyTukio(Tukio $tukio)
    {
        $tukio->delete();
        return back()->with('success', 'Tukio limefutwa.');
    }

    // ============ MIPANGILIO ============
    public function mipangilioIndex()
    {
        return view('admin.mipangilio');
    }

    public function updateMipangilio(Request $request)
    {
        return back()->with('success', 'Mipangilio imehifadhiwa.');
    }

    // ============ BADILISHA PASSWORD ============
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ], [
            'current_password.required' => 'Weka password ya sasa.',
            'password.required' => 'Weka password mpya.',
            'password.min' => 'Password mpya iwe na angalau herufi 6.',
            'password.confirmed' => 'Password mpya na uthibitisho hazifanani.',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password ya sasa si sahihi.']);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        return back()->with('success', 'Password imebadilishwa kikamilifu.');
    }
}