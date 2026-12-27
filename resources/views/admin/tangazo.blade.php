@extends('admin.layout')

@section('title', 'Matangazo - Admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Simamia Matangazo</h2>

    @if($errors->any())
        <div class="mb-4 bg-red-900/40 border border-red-700 text-red-200 px-4 py-3 rounded-lg text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.matangazo.store') }}" method="POST" enctype="multipart/form-data"
          class="bg-slate-800 p-6 rounded-xl border border-slate-700 mb-8 space-y-4">
        @csrf
        <div>
            <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Kichwa cha Tangazo (Hiari)</label>
            <input type="text" name="title" value="{{ old('title') }}"
                   class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-amber-500">
        </div>
        <div>
            <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Maelezo (Hiari)</label>
            <textarea name="content" rows="3"
                      class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white focus:outline-none focus:border-amber-500">{{ old('content') }}</textarea>
        </div>
        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Tarehe ya Mwisho (Hiari)</label>
                <input type="date" name="expiry_date" value="{{ old('expiry_date') }}"
                       class="w-full p-3 bg-slate-900 border border-slate-700 rounded-lg text-white">
            </div>
            <div>
                <label class="block text-xs uppercase tracking-wider text-slate-400 mb-1">Picha (Hiari lakini angalau picha au maandishi)</label>
                <input type="file" name="image" accept="image/*"
                       class="w-full p-2 bg-slate-900 border border-slate-700 rounded-lg text-white text-sm">
            </div>
        </div>
        <button type="submit" class="bg-amber-500 hover:bg-amber-400 text-slate-900 font-bold px-6 py-2.5 rounded-lg transition">
            Pandisha Tangazo
        </button>
    </form>

    <h3 class="text-lg font-bold mb-4">Matangazo Yaliyopo</h3>
    <div class="space-y-3">
        @forelse($matangazo as $t)
            <div class="bg-slate-800 p-4 rounded-lg border border-slate-700 flex justify-between items-start gap-4">
                <div class="flex gap-4">
                    @if($t->image)
                        <img src="{{ asset('storage/'.$t->image) }}" class="w-24 h-24 object-cover rounded-lg border border-slate-700" alt="">
                    @endif
                    <div>
                        @if($t->title)
                            <p class="font-bold text-amber-400">{{ $t->title }}</p>
                        @endif
                        @if($t->content)
                            <p class="text-slate-300 text-sm">{{ $t->content }}</p>
                        @endif
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $t->created_at->format('d M Y') }}
                            @if($t->expiry_date) • Inaisha: {{ $t->expiry_date->format('d M Y') }} @endif
                        </p>
                    </div>
                </div>
                <form action="{{ route('admin.matangazo.destroy', $t->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="text-red-400 hover:text-red-300 text-sm">Futa</button>
                </form>
            </div>
        @empty
            <p class="text-slate-500">Hakuna tangazo bado.</p>
        @endforelse
    </div>
</div>
@endsection