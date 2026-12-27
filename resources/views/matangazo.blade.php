@extends('layout')

@section('title', 'Matangazo - Uzunguni SDA')

@section('content')
<div class="relative min-h-[85vh] py-12 px-4">
    <div class="absolute inset-0 bg-gradient-to-b from-slate-950 via-slate-900 to-slate-900"></div>

    <div class="relative z-10 max-w-5xl mx-auto">
        <!-- Kichwa -->
        <div class="text-center mb-10">
            <p class="text-xs tracking-[0.2em] text-amber-400 uppercase font-semibold mb-2">Matangazo ya Kanisa</p>
            <h2 class="font-serif text-3xl md:text-4xl font-bold text-white">Ratiba na Matangazo</h2>
            <p class="text-sm text-slate-400 mt-2">Ratiba za ibada, Sabato maalum, na matukio yanayochapishwa na uongozi wa kanisa.</p>
        </div>

        <!-- JEDWALI LA RATIBA YA IBADA -->
        <div class="bg-slate-800/80 border border-slate-700 rounded-2xl p-6 mb-10 overflow-x-auto">
            <h3 class="text-xl font-serif font-bold text-amber-400 mb-4">📅 Ratiba ya Ibada</h3>
            <table class="w-full text-sm text-left">
                <thead class="text-xs uppercase text-slate-400 border-b border-slate-700">
                    <tr>
                        <th class="py-3 px-4">Siku</th>
                        <th class="py-3 px-4">Ibada / Shughuli</th>
                        <th class="py-3 px-4">Muda</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-700/60">
                    <tr class="hover:bg-slate-700/30">
                        <td class="py-3 px-4 font-semibold text-white">Jumamosi (Sabato)</td>
                        <td class="py-3 px-4 text-slate-300">Sabbath School & Ibada Kuu</td>
                        <td class="py-3 px-4 text-amber-300">09:00 – 13:00</td>
                    </tr>
                    <tr class="hover:bg-slate-700/30">
                        <td class="py-3 px-4 font-semibold text-white">Jumapili</td>
                        <td class="py-3 px-4 text-slate-300">Ibada ya Vijana / Uinjilisti</td>
                        <td class="py-3 px-4 text-amber-300">16:00 – 18:00</td>
                    </tr>
                    <tr class="hover:bg-slate-700/30">
                        <td class="py-3 px-4 font-semibold text-white">Jumatano</td>
                        <td class="py-3 px-4 text-slate-300">Maombi ya Wiki</td>
                        <td class="py-3 px-4 text-amber-300">17:00 – 19:00</td>
                    </tr>
                    <tr class="hover:bg-slate-700/30">
                        <td class="py-3 px-4 font-semibold text-white">Ijumaa</td>
                        <td class="py-3 px-4 text-slate-300">Maombi ya Ijumaa</td>
                        <td class="py-3 px-4 text-amber-300">18:00 – 19:30</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- MATANGAZO -->
        <h3 class="text-xl font-serif font-bold text-white mb-4">📢 Matangazo ya Hivi Karibuni</h3>
        <div class="grid md:grid-cols-2 gap-6">
            @forelse($matangazo as $tangazo)
                <div class="bg-slate-800/80 border border-slate-700 rounded-xl p-5 hover:border-amber-500/50 transition">
                    @if($tangazo->image)
                        <img src="{{ asset('storage/'.$tangazo->image) }}" class="rounded-lg mb-4 w-full h-52 object-cover border border-slate-700" alt="">
                    @endif
                    @if($tangazo->title)
                        <h4 class="font-bold text-amber-400 mb-2">{{ $tangazo->title }}</h4>
                    @endif
                    @if($tangazo->content)
                        <p class="text-sm text-slate-300">{{ $tangazo->content }}</p>
                    @endif
                    <p class="text-xs text-slate-500 mt-3">{{ $tangazo->created_at->format('d M Y') }}</p>
                </div>
            @empty
                <p class="text-center text-slate-500 col-span-2">Hakuna matangazo kwa sasa.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection