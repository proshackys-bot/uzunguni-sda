@extends('admin.layout')

@section('title', 'Maombi - Admin')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6">Maombi Yaliyotumwa</h2>

    <div class="space-y-3">
        @forelse($maombi as $o)
            <div class="bg-slate-800 p-4 rounded-lg border border-slate-700 flex justify-between items-start gap-4">
                <div>
                    <p class="text-slate-200">{{ $o->prayer_request }}</p>
                    <p class="text-xs text-slate-500 mt-2">{{ $o->created_at->format('d M Y, H:i') }}</p>
                </div>
                <form action="{{ route('admin.maombi.destroy', $o->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button class="text-red-400 hover:text-red-300 text-sm">Futa</button>
                </form>
            </div>
        @empty
            <p class="text-slate-500">Hakuna maombi yaliyotumwa bado.</p>
        @endforelse
    </div>
</div>
@endsection