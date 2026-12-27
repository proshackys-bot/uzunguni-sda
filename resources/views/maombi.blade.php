@extends('layout')

@section('title', 'Tuma Ombi - Uzunguni SDA')

@section('content')
<div class="relative min-h-[85vh] flex items-center justify-center py-12 px-4">
    <!-- Background Image yako: public/images/maombibg.jpg -->
    <div class="absolute inset-0 bg-cover bg-center" style="background-image: url('{{ asset('images/maombibg.jpg') }}');"></div>
    
    <!-- Overlay nyepesi tu (35-40%) ili picha ionekane wazi lakini maandishi yasomeke -->
    <div class="absolute inset-0 bg-slate-950/40"></div>

    <!-- Card ya Form katikati -->
    <div class="relative z-10 max-w-xl w-full bg-slate-900/75 backdrop-blur-sm border border-slate-700 p-8 rounded-2xl shadow-2xl">
        
        <div class="text-center mb-8">
            <p class="text-xs tracking-[0.2em] text-amber-400 uppercase font-semibold mb-2">Tuombe Pamoja</p>
            <h2 class="font-serif text-3xl font-bold text-white">Tuma Ombi Lako</h2>
            <p class="text-sm text-slate-300 mt-2">Andika ombi lako kwa usiri kamili. Hatuhitaji jina wala namba yako.</p>
        </div>

        @if($errors->any())
            <div class="mb-6 bg-red-900/40 border border-red-700 text-red-200 px-4 py-3 rounded-lg text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('maombi.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-300 mb-1">Ombi Lako</label>
                <textarea name="prayer_request" rows="5" placeholder="Andika ombi lako hapa..." required
                          class="w-full p-4 bg-slate-950/70 border border-slate-600 rounded-lg text-white placeholder-slate-400 focus:outline-none focus:border-amber-500 transition">{{ old('prayer_request') }}</textarea>
            </div>

            <button type="submit" class="w-full bg-slate-200 hover:bg-white text-slate-900 font-bold py-3 px-6 rounded-full transition flex items-center justify-center space-x-2">
                <span>📡</span>
                <span>Tuma Ombi & Uende WhatsApp</span>
            </button>
        </form>

        <p class="text-center text-xs text-slate-400 mt-6">
            Ukishatuma, utapelekwa moja kwa moja kwenye WhatsApp ya kanisa (0628014326) na ujumbe wako tayari.
        </p>
    </div>
</div>
@endsection