@extends('admin.layout')

@section('title', 'Fungu la Siku - Admin')

@section('content')
<div class="max-w-3xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Fungu la Siku</h2>

    @if($errors->any())
        <div class="mb-4 bg-red-900/40 border border-red-700 text-red-200 px-4 py-3 rounded-lg text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Fungu la sasa (kama lipo) -->
    @if($fungu)
        <div class="bg-slate-800 p-5 rounded-xl border border-amber-500/40 mb-8">
            <p class="text-xs uppercase tracking-wider text-amber-400 font-semibold mb-2">Fungu la Sasa</p>
            <p class="font-serif italic text-lg text-white leading-relaxed">"{{ $fungu->verse }}"</p>
            <p class="text-sm text-slate-400 mt-2">— {{ $fungu->title }} ({{ $fungu->date->format('d M Y') }})</p>
        </div>
    @else
        <div class="bg-slate-800 p-5 rounded-xl border border-slate-700 mb-8 text-slate-400 text-sm">
            Hakuna fungu lililowekwa bado. Weka fungu jipya hapa chini.
        </div>
    @endif

    <!-- Fomu ya kuweka/kubadilisha fungu -->
    <form action="{{ route('admin.fungu.store') }}" method="POST" class="bg-slate-800 p-6 rounded-xl border border-slate-700 space-y-4">
        @csrf
        <p class="text-xs text-slate-400 mb-2">
            Ukishaweka fungu jipya, litabadilisha fungu la zamani moja kwa moja.
        </p>

        <div>
            <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Kichwa (Mfano: Zaburi 23:1)</label>
            <input type="text" name="title" value="{{ old('title', $fungu->title ?? '') }}" required
                   class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-amber-500">
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Maandiko</label>
            <textarea name="verse" rows="4" required
                      class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-amber-500">{{ old('verse', $fungu->verse ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Tarehe</label>
            <input type="date" name="date" value="{{ old('date', isset($fungu) ? $fungu->date->format('Y-m-d') : date('Y-m-d')) }}" required
                   class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-amber-500">
        </div>

        <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-slate-900 font-bold px-6 py-2.5 rounded-lg transition">
            {{ $fungu ? 'Badilisha Fungu' : 'Weka Fungu' }}
        </button>
    </form>
</div>
@endsection