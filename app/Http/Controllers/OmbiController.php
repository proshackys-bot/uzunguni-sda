<?php

namespace App\Http\Controllers;

use App\Models\Ombi;
use Illuminate\Http\Request;

class OmbiController extends Controller
{
    public function create()
    {
        return view('maombi');
    }

    public function store(Request $request)
    {
        // Tunahitaji tu ombi (prayer_request) — hakuna jina wala namba
        $validated = $request->validate([
            'prayer_request' => 'required|string|max:2000',
        ]);

        // Hifadhi kwenye database (kwa usiri, tunaweka placeholder)
        Ombi::create([
            'name' => 'Mtumiaji wa Website',
            'phone' => 'Siri',
            'prayer_request' => $validated['prayer_request'],
        ]);

        // Namba ya WhatsApp ya kanisa: 0628014326 -> 255628014326
        $churchPhone = "255628014326";

        // Ujumbe tayari wa WhatsApp
        $message = urlencode("Habari, nimeandika ombi langu kwenye website ya Uzunguni SDA Church:\n\n" . $validated['prayer_request'] . "\n\nTafadhali tuombe kwa pamoja.");

        $whatsappUrl = "https://wa.me/{$churchPhone}?text={$message}";

        // Mpeleke mtumiaji moja kwa moja WhatsApp
        return redirect()->away($whatsappUrl);
    }
}