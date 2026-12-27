@extends('admin.layout')

@section('title', 'Matukio - Admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Simamia Matukio (Calendar)</h2>

    @if($errors->any())
        <div class="mb-4 bg-red-900/40 border border-red-700 text-red-200 px-4 py-3 rounded-lg text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.tukio.store') }}" method="POST" class="bg-slate-800 p-6 rounded-xl border border-slate-700 mb-8 space-y-4">
        @csrf
        <div>
            <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Jina la Tukio</label>
            <input type="text" name="title" value="{{ old('title') }}" required
                   class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-amber-500">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Maelezo (hiari)</label>
            <textarea name="description" rows="2"
                      class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-amber-500">{{ old('description') }}</textarea>
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Tarehe ya Tukio</label>
            <input type="date" name="event_date" value="{{ old('event_date', date('Y-m-d')) }}" required
                   class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-amber-500">
        </div>
        <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-slate-900 font-bold px-6 py-2.5 rounded-lg transition">
            Ongeza Tukio
        </button>
    </form>

    <h3 class="text-lg font-bold mb-4">Matukio Yaliyowekwa</h3>
    <div class="space-y-3">
        @forelse($tukio as $t)
            <div class="bg-slate-800 p-4 rounded-lg border border-slate-700 flex justify-between items-start gap-4">
                <div>
                    <p class="font-bold text-amber-400">{{ $t->title }}</p>
                    @if($t->description)
                        <p class="text-slate-300 text-sm">{{ $t->description }}</p>
                    @endif
                    <p class="text-xs text-slate-500 mt-1">{{ $t->event_date->format('d M Y') }}</p>
                </div>
                <form action="{{ route('admin.tukio.destroy', $t->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="text-red-400 hover:text-red-300 text-sm">Futa</button>
                </form>
            </div>
        @empty
            <p class="text-slate-500">Hakuna tukio bado.</p>
        @endforelse
    </div>
</div>
@endsection