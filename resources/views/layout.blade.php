<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Uzunguni SDA Church')</title>

    <!-- ============ SEO META TAGS ============ -->
    <meta name="description" content="Uzunguni SDA Church - Nyumba ya Imani, Tumaini na Amani. Tovuti rasmi ya kanisa la Uzunguni SDA. Matangazo, maombi, kalenda ya matukio, na zaidi.">
    <meta name="keywords" content="Uzunguni SDA, SDA Church Tanzania, kanisa la Uzunguni, matangazo ya kanisa, maombi, sabato, ibada, Seventh Day Adventist">
    <meta name="author" content="Uzunguni SDA Church">
    <meta name="robots" content="index, follow">

    <!-- Open Graph (kwa WhatsApp/Facebook share) -->
    <meta property="og:title" content="Uzunguni SDA Church">
    <meta property="og:description" content="Nyumba ya Imani, Tumaini na Amani. Karibu Uzunguni SDA.">
    <meta property="og:image" content="{{ asset('images/sda-logo.jpg') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Uzunguni SDA Church">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Uzunguni SDA Church">
    <meta name="twitter:description" content="Nyumba ya Imani, Tumaini na Amani.">
    <meta name="twitter:image" content="{{ asset('images/sda-logo.jpg') }}">

    <!-- ============ FONTS & TAILWIND ============ -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&family=Oswald:wght@500;600;700&family=Playfair+Display:ital,wght@0,600;0,700;1,400&family=Cormorant+Garamond:ital,wght@1,400;1,600&display=swap" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #0f172a; color: #f8fafc; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .brand-title {
            font-family: 'Oswald', sans-serif;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            line-height: 1;
        }
        .font-orpheus {
            font-family: 'Cormorant Garamond', serif;
            font-style: italic;
        }

        /* Hamburger lines animation */
        .hamburger-line {
            display: block;
            width: 26px;
            height: 2.5px;
            background-color: currentColor;
            border-radius: 2px;
            transition: transform 0.3s ease, opacity 0.25s ease;
        }
        .hamburger-open .line-1 { transform: translateY(8px) rotate(45deg); }
        .hamburger-open .line-2 { opacity: 0; }
        .hamburger-open .line-3 { transform: translateY(-8px) rotate(-45deg); }

        /* Dropdown transition */
        .dropdown-menu {
            transform-origin: top right;
            transition: opacity 0.2s ease, transform 0.2s ease;
        }
        .dropdown-hidden {
            opacity: 0;
            transform: scale(0.95) translateY(-6px);
            pointer-events: none;
        }
    </style>
</head>
<body class="bg-slate-900 text-slate-100 min-h-screen flex flex-col justify-between">

    <!-- Header/Navbar -->
    <header class="w-full fixed top-0 left-0 right-0 z-40 bg-slate-950/85 backdrop-blur-md border-b border-slate-800/70">
        <div class="max-w-6xl mx-auto px-4 py-4 md:py-5 flex items-center justify-between relative">
            
            <!-- KUSHOTO: Logo + Jina -->
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <img src="{{ asset('images/sda-logo.jpg') }}" alt="Uzunguni SDA Logo"
                     class="w-12 h-12 md:w-16 md:h-16 rounded-full object-cover border-2 border-amber-500/80 shadow-lg">
                <span class="brand-title text-xl md:text-4xl text-amber-400 drop-shadow-lg">
                    Uzunguni SDA
                </span>
            </a>

            <!-- KULIA: Hamburger + Dropdown -->
            <div class="relative">
                <button id="menuBtn" aria-label="Fungua Menu"
                        class="flex items-center text-slate-200 hover:text-amber-400 transition p-2 rounded-lg hover:bg-slate-800/60">
                    <span id="hamburgerIcon" class="flex flex-col gap-[5.5px]">
                        <span class="hamburger-line line-1"></span>
                        <span class="hamburger-line line-2"></span>
                        <span class="hamburger-line line-3"></span>
                    </span>
                </button>

                <div id="mobileMenu" class="dropdown-menu dropdown-hidden absolute right-0 mt-2 w-52 bg-slate-950 border border-slate-800 rounded-xl shadow-2xl overflow-hidden z-50">
                    <nav class="flex flex-col text-sm">
                        <a href="{{ route('home') }}" class="px-4 py-3 hover:bg-slate-800 hover:text-amber-400 transition {{ request()->routeIs('home') ? 'text-amber-400 font-semibold bg-slate-800/50' : 'text-slate-300' }}">Nyumbani</a>
                        <a href="{{ route('matangazo') }}" class="px-4 py-3 hover:bg-slate-800 hover:text-amber-400 transition {{ request()->routeIs('matangazo') ? 'text-amber-400 font-semibold bg-slate-800/50' : 'text-slate-300' }}">Matangazo</a>
                        <a href="{{ route('maombi') }}" class="px-4 py-3 hover:bg-slate-800 hover:text-amber-400 transition {{ request()->routeIs('maombi') ? 'text-amber-400 font-semibold bg-slate-800/50' : 'text-slate-300' }}">Maombi</a>
                        <a href="{{ route('calendar') }}" class="px-4 py-3 hover:bg-slate-800 hover:text-amber-400 transition {{ request()->routeIs('calendar') ? 'text-amber-400 font-semibold bg-slate-800/50' : 'text-slate-300' }}">Calendar</a>
                    </nav>
                </div>
            </div>
        </div>
    </header>

    <!-- Spacer kwa sababu header ni fixed -->
    <div class="h-16 md:h-20"></div>

    <!-- Main Content -->
    <main class="flex-grow w-full">
        @if(session('success'))
            <div class="max-w-4xl mx-auto mt-4 bg-emerald-900/50 border border-emerald-700 text-emerald-200 px-4 py-2 rounded-lg text-center">
                {{ session('success') }}
            </div>
        @endif
        @yield('content')
    </main>

    <!-- ============ BELL NOTIFICATION BUTTON ============ -->
    <div class="fixed bottom-8 left-28 z-50">
        <button id="bellBtn" title="Washa notifications"
                class="bg-slate-800/80 p-4 rounded-full border border-slate-700 text-white shadow-lg hover:bg-slate-700 transition relative">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-5-5.91V4a1 1 0 10-2 0v1.09A6 6 0 006 11v3.2c0 .53-.21 1.04-.59 1.41L4 17h5m6 0a3 3 0 11-6 0" />
            </svg>
            <span id="bellDot" class="hidden absolute -top-0.5 -right-0.5 w-3.5 h-3.5 bg-emerald-500 rounded-full border-2 border-slate-900"></span>
        </button>

        <div id="bellTooltip" class="hidden absolute left-20 bottom-3 bg-slate-950 border border-slate-700 text-xs text-slate-300 px-3 py-2 rounded-lg whitespace-nowrap shadow-xl">
            Bonyeza kuwezesha notifications
        </div>
    </div>

    <!-- ============ WHATSAPP FLOATING BUTTON ============ -->
    <a href="https://wa.me/255628014326" target="_blank" class="fixed bottom-8 right-28 z-50 bg-emerald-600 hover:bg-emerald-500 text-white p-4 rounded-full shadow-lg transition flex items-center justify-center">
        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 21l1.65-3.8a9 9 0 1 1 3.4 2.9L3 21"/><path d="M9 10a.5.5 0 0 0 1 0V9a.5.5 0 0 0-1 0v1a5 5 0 0 0 5 5h1a.5.5 0 0 0 0-1h-1a.5.5 0 0 0 0 1"/></svg>
    </a>

    <!-- ============ SCRIPTS ============ -->
    <script>
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');
        const hamburgerIcon = document.getElementById('hamburgerIcon');

        function toggleMenu() {
            const isHidden = mobileMenu.classList.contains('dropdown-hidden');
            if (isHidden) {
                mobileMenu.classList.remove('dropdown-hidden');
                hamburgerIcon.classList.add('hamburger-open');
            } else {
                mobileMenu.classList.add('dropdown-hidden');
                hamburgerIcon.classList.remove('hamburger-open');
            }
        }

        menuBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            toggleMenu();
        });

        document.addEventListener('click', (e) => {
            if (!mobileMenu.contains(e.target) && !menuBtn.contains(e.target)) {
                mobileMenu.classList.add('dropdown-hidden');
                hamburgerIcon.classList.remove('hamburger-open');
            }
        });

        const bellBtn = document.getElementById('bellBtn');
        const bellDot = document.getElementById('bellDot');
        const bellTooltip = document.getElementById('bellTooltip');

        function showTooltip(text) {
            bellTooltip.textContent = text;
            bellTooltip.classList.remove('hidden');
            clearTimeout(bellTooltip._timeout);
            bellTooltip._timeout = setTimeout(() => {
                bellTooltip.classList.add('hidden');
            }, 3000);
        }

        if ('Notification' in window && Notification.permission === 'granted') {
            bellDot.classList.remove('hidden');
        }

        bellBtn.addEventListener('click', async () => {
            if (!('Notification' in window)) {
                showTooltip('Browser yako haiauni notifications.');
                return;
            }

            if (Notification.permission === 'granted') {
                showTooltip('Notifications tayari zimewashwa ✓');
                bellDot.classList.remove('hidden');
                return;
            }

            if (Notification.permission === 'denied') {
                showTooltip('Notifications zimezuiwa. Ruhusu kwenye browser settings.');
                return;
            }

            const permission = await Notification.requestPermission();
            if (permission === 'granted') {
                bellDot.classList.remove('hidden');
                showTooltip('Asante! Utaweza kupata notifications.');
                new Notification('Uzunguni SDA Church', {
                    body: 'Notifications zimewashwa! Utapata taarifa za matangazo mapya.',
                    icon: '{{ asset("images/sda-logo.jpg") }}'
                });
            } else {
                showTooltip('Hukuruhusu notifications.');
            }
        });
    </script>

</body>
</html>