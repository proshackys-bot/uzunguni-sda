@extends('admin.layout')

@section('title', 'Admin Dashboard - Uzunguni SDA')

@section('content')
<div class="max-w-6xl mx-auto">
    <h2 class="text-3xl font-bold mb-6">Admin Dashboard</h2>

    <!-- Counts -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <a href="{{ route('admin.fungu') }}" class="bg-slate-800 p-5 rounded-xl border border-slate-700 hover:border-amber-500 transition">
            <div class="flex items-center justify-between mb-2">
                <p class="text-slate-400 text-sm">Fungu</p>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                </svg>
            </div>
            <p class="text-3xl font-bold text-amber-400">{{ $counts['fungu'] }}</p>
        </a>

        <a href="{{ route('admin.matangazo') }}" class="bg-slate-800 p-5 rounded-xl border border-slate-700 hover:border-amber-500 transition">
            <div class="flex items-center justify-between mb-2">
                <p class="text-slate-400 text-sm">Matangazo</p>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                </svg>
            </div>
            <p class="text-3xl font-bold text-amber-400">{{ $counts['matangazo'] }}</p>
        </a>

        <a href="{{ route('admin.maombi') }}" class="bg-slate-800 p-5 rounded-xl border border-slate-700 hover:border-amber-500 transition">
            <div class="flex items-center justify-between mb-2">
                <p class="text-slate-400 text-sm">Maombi</p>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                </svg>
            </div>
            <p class="text-3xl font-bold text-amber-400">{{ $counts['maombi'] }}</p>
        </a>

        <a href="{{ route('admin.tukio') }}" class="bg-slate-800 p-5 rounded-xl border border-slate-700 hover:border-amber-500 transition">
            <div class="flex items-center justify-between mb-2">
                <p class="text-slate-400 text-sm">Matukio</p>
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
            </div>
            <p class="text-3xl font-bold text-amber-400">{{ $counts['matukio'] }}</p>
        </a>
    </div>

    <!-- Matangazo ya hivi karibuni -->
    <div class="mb-8">
        <h3 class="text-xl font-bold mb-4">Matangazo ya Hivi Karibuni</h3>
        <div class="space-y-3">
            @forelse($matangazo as $t)
                <div class="bg-slate-800 p-4 rounded-lg border border-slate-700">
                    @if($t->title)
                        <p class="font-bold text-amber-400">{{ $t->title }}</p>
                    @endif
                    @if($t->content)
                        <p class="text-sm text-slate-300">{{ $t->content }}</p>
                    @endif
                    <p class="text-xs text-slate-500 mt-1">{{ $t->created_at->format('d M Y') }}</p>
                </div>
            @empty
                <p class="text-slate-500">Hakuna matangazo bado.</p>
            @endforelse
        </div>
    </div>

    <!-- Maombi ya hivi karibuni -->
    <div class="mb-8">
        <h3 class="text-xl font-bold mb-4">Maombi ya Hivi Karibuni</h3>
        <div class="space-y-3">
            @forelse($maombi as $o)
                <div class="bg-slate-800 p-4 rounded-lg border border-slate-700">
                    <p class="text-sm text-slate-300">{{ $o->prayer_request }}</p>
                    <p class="text-xs text-slate-500 mt-1">{{ $o->created_at->format('d M Y') }}</p>
                </div>
            @empty
                <p class="text-slate-500">Hakuna maombi bado.</p>
            @endforelse
        </div>
    </div>

    <!-- Matukio ya hivi karibuni -->
    <div>
        <h3 class="text-xl font-bold mb-4">Matukio Yajayo</h3>
        <div class="space-y-3">
            @forelse($tukio as $tk)
                <div class="bg-slate-800 p-4 rounded-lg border border-slate-700">
                    <p class="font-bold text-amber-400">{{ $tk->title }}</p>
                    @if($tk->description)
                        <p class="text-sm text-slate-300">{{ $tk->description }}</p>
                    @endif
                    <p class="text-xs text-slate-500 mt-1">{{ $tk->event_date->format('d M Y') }}</p>
                </div>
            @empty
                <p class="text-slate-500">Hakuna matukio bado.</p>
            @endforelse
        </div>
    </div>
</div>
@endsection