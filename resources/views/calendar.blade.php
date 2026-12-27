@extends('layout')

@section('title', 'Kalenda ya Matukio - Uzunguni SDA')

@section('content')
<div class="relative min-h-[85vh] py-12 px-4">
    <!-- Background Dark Overlay -->
    <div class="absolute inset-0 bg-gradient-to-b from-slate-950 via-slate-900 to-slate-900"></div>

    <div class="relative z-10 max-w-3xl mx-auto">
        <div class="text-center mb-8">
            <p class="text-xs tracking-[0.2em] text-amber-400 uppercase font-semibold mb-2">Matukio ya Kanisa</p>
            <h2 class="font-serif text-2xl md:text-3xl font-bold text-white">Kalenda ya Mwaka</h2>
            <p class="text-xs text-slate-400 mt-1">Ona matukio yote yajayo ya Uzunguni SDA Church.</p>
        </div>

        <!-- Container ya FullCalendar (imepunguzwa ukubwa) -->
        <div class="bg-slate-800/80 border border-slate-700 p-3 md:p-4 rounded-2xl shadow-2xl">
            <div id="calendar" class="text-sm"></div>
        </div>

        <!-- Orodha ya Matukio (imepunguzwa) -->
        <div class="mt-6">
            <h3 class="text-base font-serif font-bold text-white mb-3">Matukio Yajayo</h3>
            <div class="grid gap-2">
                @forelse($tukio as $t)
                    <div class="bg-slate-800/60 border border-slate-700 px-4 py-3 rounded-lg flex justify-between items-center">
                        <div>
                            <p class="font-semibold text-amber-400 text-sm">{{ $t->title }}</p>
                            @if($t->description)
                                <p class="text-xs text-slate-300 mt-0.5">{{ $t->description }}</p>
                            @endif
                        </div>
                        <span class="inline-block bg-slate-900 border border-slate-700 px-2.5 py-1 rounded-full text-[11px] text-slate-300 shrink-0 ml-3">
                            {{ $t->event_date->format('d M Y') }}
                        </span>
                    </div>
                @empty
                    <p class="text-slate-500 text-xs">Hakuna matukio yaliyowekwa kwa sasa.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>

<!-- FullCalendar CDN -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<style>
    /* Dark theme override kwa FullCalendar */
    .fc {
        --fc-border-color: #334155;
        --fc-page-bg-color: transparent;
        --fc-neutral-bg-color: #1e293b;
        --fc-today-bg-color: rgba(245, 158, 11, 0.12);
        --fc-event-bg-color: #f59e0b;
        --fc-event-border-color: #f59e0b;
        --fc-event-text-color: #0f172a;
        font-size: 0.8rem;
    }
    .fc .fc-toolbar-title {
        font-size: 1rem;
        color: #f8fafc;
        font-family: 'Playfair Display', serif;
        font-weight: 700;
    }
    .fc .fc-button {
        background-color: #1e293b;
        border-color: #334155;
        color: #e2e8f0;
        font-size: 0.75rem;
        padding: 0.25rem 0.6rem;
    }
    .fc .fc-button:hover {
        background-color: #334155;
    }
    .fc .fc-col-header-cell-cushion,
    .fc .fc-daygrid-day-number {
        color: #cbd5e1;
        text-decoration: none;
    }
    .fc .fc-daygrid-day.fc-day-today .fc-daygrid-day-number {
        color: #fbbf24;
        font-weight: 700;
    }
</style>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        contentHeight: 'auto',
        aspectRatio: 1.4,
        headerToolbar: {
            left: 'prev,next',
            center: 'title',
            right: ''
        },
        buttonText: {
            prev: '‹',
            next: '›'
        },
        dayMaxEvents: 2,
        events: [
            @foreach($tukio as $t)
            {
                title: "{{ addslashes($t->title) }}",
                start: "{{ $t->event_date->format('Y-m-d') }}",
                description: "{{ addslashes($t->description ?? '') }}"
            },
            @endforeach
        ]
    });
    calendar.render();
});
</script>
@endsection