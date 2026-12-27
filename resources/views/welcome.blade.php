@extends('layout')

@section('title', 'Nyumbani - Uzunguni SDA')

@section('content')
<div class="relative w-full h-[88vh] flex items-center justify-center overflow-hidden">
    
    <!-- Background Image: public/images/blues.jpg -->
    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat" 
         style="background-image: url('{{ asset('images/blues.jpg') }}');">
    </div>
    
    <!-- Overlay nyepesi (30%) + gradient ndogo ili picha ionekane wazi -->
    <div class="absolute inset-0 bg-slate-950/30"></div>
    <div class="absolute inset-0 bg-gradient-to-b from-slate-950/60 via-transparent to-slate-900"></div>

    <!-- Content Katikati -->
    <div class="relative z-10 text-center px-4 max-w-3xl mx-auto">
        
        <!-- Kichwa Kidogo -->
        <p class="text-xs md:text-sm tracking-[0.25em] text-amber-400 uppercase font-bold mb-3 drop-shadow-lg">
            Usikate Tamaa
        </p>

        <!-- Maandishi Makubwa (Serif) -->
        <h1 class="font-serif text-4xl md:text-6xl font-bold leading-tight mb-6 text-white drop-shadow-2xl">
            Karibu Uzunguni SDA<br>
            <span class="text-slate-200">Mungu hufanya Mambo yote kuwa Mapya!</span>
        </h1>

        <p class="text-slate-100 text-base md:text-lg mb-8 max-w-xl mx-auto font-light drop-shadow-lg">
            Mweleze Mungu kilicho moyoni. Tutafurahi kuomba pamoja nawe na kukusaidia ushike ahadi zake.
        </p>

        <!-- Vitufe (Maombi + WhatsApp/Simu) -->
        <div class="flex justify-center items-center space-x-4 mb-10">
            <!-- Kitufe cha Maombi -->
            <a href="{{ route('maombi') }}" class="flex items-center space-x-2 bg-white hover:bg-slate-100 text-slate-900 px-7 py-3.5 rounded-full font-bold text-sm shadow-xl transition transform hover:scale-105">
                <span>📡</span>
                <span>Maombi</span>
            </a>
            
            <!-- Kitufe cha Simu -->
            <a href="tel:+255628014326" class="bg-slate-900/80 hover:bg-slate-800 text-white p-3.5 rounded-full border border-slate-500/50 backdrop-blur-sm shadow-xl transition transform hover:scale-105">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
            </a>

            <!-- Kitufe cha WhatsApp -->
            <a href="https://wa.me/255628014326" target="_blank" class="bg-slate-900/80 hover:bg-slate-800 text-white p-3.5 rounded-full border border-slate-500/50 backdrop-blur-sm shadow-xl transition transform hover:scale-105">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5z"/></svg>
            </a>
        </div>

        <!-- Fungu la Siku (Dynamic) -->
        <div class="max-w-lg mx-auto border-t border-white/20 pt-6">
            @if(isset($fungu) && $fungu)
                <p class="font-orpheus italic text-lg text-white leading-relaxed mb-2 drop-shadow-lg">
                    "{{ $fungu->verse }}"
                </p>
                <p class="text-xs tracking-widest text-amber-300 uppercase drop-shadow">{{ $fungu->title }}</p>
            @else
                <p class="font-orpheus italic text-lg text-white leading-relaxed mb-2 drop-shadow-lg">
                    "Wakamkosa mwili wake, wakaja wakisema kwamba wameona malaika walioonekana kwao, wakasema yu hai."
                </p>
                <p class="text-xs tracking-widest text-amber-300 uppercase drop-shadow">Luka 24:23</p>
            @endif
        </div>

    </div>

    <!-- Dots za chini -->
    <div class="absolute bottom-8 left-0 right-0 flex justify-center space-x-2 z-10">
        <span class="w-2.5 h-2.5 rounded-full bg-white shadow"></span>
        <span class="w-2.5 h-2.5 rounded-full bg-white/40"></span>
        <span class="w-2.5 h-2.5 rounded-full bg-white/40"></span>
        <span class="w-2.5 h-2.5 rounded-full bg-white/40"></span>
    </div>
</div>

<!-- Font ya Cormorant Garamond (inayofanana na Orpheus) -->
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@1,400;1,600&display=swap" rel="stylesheet">
<style>
    .font-orpheus {
        font-family: 'Cormorant Garamond', serif;
        font-style: italic;
    }
</style>
@endsection