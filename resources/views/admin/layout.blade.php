<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Uzunguni SDA')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Lora:ital,wght@0,400;0,600;0,700;1,400;1,600&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; color: #f8fafc; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .logo-title {
            font-family: 'Lora', serif;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            background: linear-gradient(90deg, #f59e0b, #fbbf24, #f59e0b);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .logo-subtitle {
            font-family: 'Lora', serif;
            font-style: italic;
            font-weight: 400;
            letter-spacing: 0.15em;
            text-transform: uppercase;
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen">

    <div class="flex min-h-screen">

        <!-- SIDEBAR YA ADMIN -->
        <aside class="w-64 bg-slate-950 border-r border-slate-800 flex-shrink-0 hidden md:flex flex-col">
            <!-- Logo + Jina la Kisanii -->
            <div class="p-5 border-b border-slate-800">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
                    <img src="{{ asset('images/sda-logo.jpg') }}"
                         alt="Uzunguni SDA Logo"
                         class="w-14 h-14 rounded-full object-cover border-2 border-amber-500/80 shadow-lg">
                    <div class="leading-tight">
                        <span class="logo-title block text-lg">
                            Uzunguni
                        </span>
                        <span class="logo-subtitle block text-[10px] text-amber-400 mt-1">
                            Admin Panel
                        </span>
                    </div>
                </a>
            </div>

            <nav class="flex-1 p-4 space-y-2 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-slate-800 text-amber-400 font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }} transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10a1 1 0 001 1h4v-6h4v6h4a1 1 0 001-1V10" />
                    </svg>
                    Dashboard
                </a>

                <a href="{{ route('admin.fungu') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.fungu') ? 'bg-slate-800 text-amber-400 font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }} transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                    </svg>
                    Fungu la Siku
                </a>

                <a href="{{ route('admin.matangazo') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.matangazo') ? 'bg-slate-800 text-amber-400 font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }} transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z" />
                    </svg>
                    Matangazo
                </a>

                <a href="{{ route('admin.maombi') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.maombi') ? 'bg-slate-800 text-amber-400 font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }} transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                    </svg>
                    Maombi
                </a>

                <a href="{{ route('admin.tukio') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.tukio') ? 'bg-slate-800 text-amber-400 font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }} transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Matukio
                </a>

                <a href="{{ route('admin.mipangilio') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg {{ request()->routeIs('admin.mipangilio') ? 'bg-slate-800 text-amber-400 font-semibold' : 'text-slate-300 hover:bg-slate-800/60' }} transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    Mipangilio
                </a>
            </nav>

            <div class="p-4 border-t border-slate-800">
                <a href="{{ route('home') }}" target="_blank"
                   class="flex items-center gap-2 text-xs text-slate-500 hover:text-slate-300 mb-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    Ona Website
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="flex items-center gap-2 w-full px-4 py-2 rounded-lg text-red-400 hover:bg-red-900/30 text-sm transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a2 2 0 01-2 2H6a2 2 0 01-2-2V7a2 2 0 012-2h5a2 2 0 012 2v1" />
                        </svg>
                        Toka (Logout)
                    </button>
                </form>
            </div>
        </aside>

        <!-- SEHEMU KUU YA ADMIN -->
        <div class="flex-1 flex flex-col">
            <!-- Mobile Top Bar -->
            <header class="md:hidden bg-slate-950 border-b border-slate-800 px-4 py-3 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('images/sda-logo.jpg') }}" alt="Logo" class="w-9 h-9 rounded-full object-cover border border-amber-500/70">
                    <div class="leading-tight">
                        <span class="logo-title block text-sm">Uzunguni</span>
                        <span class="logo-subtitle block text-[8px] text-amber-400">Admin Panel</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-xs text-red-400">Logout</button>
                </form>
            </header>

            <!-- CONTENT -->
            <main class="flex-1 p-6 md:p-8 overflow-y-auto">
                @if(session('success'))
                    <div class="mb-6 bg-emerald-900/50 border border-emerald-700 text-emerald-200 px-4 py-3 rounded-lg">
                        {{ session('success') }}
                    </div>
                @endif
                @yield('content')
            </main>
        </div>

    </div>

</body>
</html>