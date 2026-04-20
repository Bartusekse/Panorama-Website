<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panorama</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="icon" type="image/png" href="{{ asset('favicon1.png') }}">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <style type="text/tailwindcss">
      @theme {
        --color-brand-50: #EBF5FF;
        --color-brand-200: #B8DCF0;
        --color-brand-500: #4A86C8;
        --color-brand-600: #2A5FAC;
        --font-display: 'Outfit', sans-serif;
        --font-body: 'Plus Jakarta Sans', sans-serif;
        @keyframes pulse-dot {
          0%, 100% { opacity: 1; transform: scale(1); }
          50% { opacity: 0.5; transform: scale(1.4); }
        }
      }
      body { font-family: var(--font-body); }
      .reveal { opacity: 0; transform: translateY(20px); transition: all 0.6s ease-out; }
      .reveal.visible { opacity: 1; transform: translateY(0); }
    </style>
</head>
<body class="min-h-screen flex flex-col bg-white text-slate-900">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    @include('partials.cta')

    @include('partials.footer')



    <script>
        // Animacja przy skrolowaniu
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) entry.target.classList.add('visible');
            });
        }, { threshold: 0.1 });

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        });
    </script>
    @stack('scripts')
</body>
</html>
<div id="accessibility-widget" class="fixed bottom-6 right-6 sm:right-auto sm:left-6 z-[9999] font-sans">
    <!-- Kontener z grupą do tooltipa -->
    <div class="relative group">
        <!-- Przycisk główny -->
        <button onclick="toggleAccessibilityMenu()" class="w-12 h-12 bg-white border border-slate-200 text-slate-600 rounded-full shadow-md hover:border-[#E67E22] hover:text-[#E67E22] hover:shadow-lg transition-all duration-300 flex items-center justify-center p-0" title="Dostępność">
            <svg class="w-6 h-6 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: block; margin: 0 auto;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
        </button>

        <!-- Wysuwany napis "Dostępność" z prawej strony przycisku -->
        <div class="absolute left-full top-1/2 -translate-y-1/2 ml-3 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-300 whitespace-nowrap bg-white border border-slate-200 text-slate-700 text-sm font-bold py-2 px-4 rounded-full shadow-md pointer-events-none z-10">
            Dostępność
            <!-- Trójkącik -->
            <div class="absolute left-0 top-1/2 -translate-y-1/2 -ml-1.5 w-3 h-3 bg-white border-l border-b border-slate-200 rotate-45"></div>
        </div>
    </div>

    <!-- Menu widgetu (ustawienia) -->
    <div id="accessibility-menu" class="hidden absolute bottom-16 right-0 sm:right-auto sm:left-0 bg-white rounded-2xl shadow-xl border border-slate-100 p-3 w-60 animate-in fade-in zoom-in-95 duration-200 origin-bottom-right sm:origin-bottom-left">
        <div class="space-y-1">
            <p class="text-[10px] font-black uppercase tracking-wider text-slate-400 px-3 mb-2">Ustawienia widoku</p>

            <button onclick="changeFontSize(1)" class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:bg-[#E67E22]/10 hover:text-[#E67E22] transition-all">
                Powiększ <span class="text-base">A+</span>
            </button>

            <button onclick="changeFontSize(-1)" class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:bg-[#E67E22]/10 hover:text-[#E67E22] transition-all">
                Pomniejsz <span class="text-base">A-</span>
            </button>

            <button onclick="toggleContrast()" class="w-full flex items-center justify-between px-4 py-2.5 rounded-xl text-sm font-bold text-slate-700 hover:bg-[#E67E22]/10 hover:text-[#E67E22] transition-all">
                Kontrast <span>🌓</span>
            </button>

            <div class="h-px bg-slate-100 my-2 mx-3"></div>

            <button onclick="resetAccessibility()" class="w-full px-4 py-2 text-xs font-bold uppercase tracking-wider text-slate-500 hover:bg-slate-100 rounded-xl transition-all">
                Resetuj wszystko
            </button>
        </div>
    </div>
</div>

<style>
    /* Tryb wysokiego kontrastu – nie psuje widgetu */
    body.high-contrast {
        background-color: #000 !important;
        color: #ffff00 !important;
    }
    body.high-contrast *:not(#accessibility-widget):not(#accessibility-widget *) {
        background-color: #000 !important;
        color: #ffff00 !important;
        border-color: #ffff00 !important;
        box-shadow: none !important;
        background-image: none !important;
    }
    body.high-contrast a:not(#accessibility-widget *) {
        text-decoration: underline !important;
        font-weight: 900 !important;
    }
    /* Widget w kontraście pozostaje czytelny */
    body.high-contrast #accessibility-widget,
    body.high-contrast #accessibility-widget * {
        background-color: white !important;
        color: #1e293b !important;
        border-color: #e2e8f0 !important;
    }
    body.high-contrast #accessibility-widget button {
        background-color: white !important;
        color: #1e293b !important;
    }
    body.high-contrast #accessibility-widget button:hover {
        background-color: #E67E22 !important;
        color: white !important;
    }
    /* Poprawka dla tooltipa w kontraście */
    body.high-contrast .group .absolute.bg-white {
        background-color: white !important;
        color: #1e293b !important;
        border-color: #e2e8f0 !important;
    }
    body.high-contrast .group .absolute.bg-white .rotate-45 {
        background-color: white !important;
        border-color: #e2e8f0 !important;
    }
</style>

<script>
    let currentFontSize = parseInt(localStorage.getItem('f-size')) || 100;

    if(localStorage.getItem('contrast') === 'true') document.body.classList.add('high-contrast');
    document.documentElement.style.fontSize = currentFontSize + '%';

    function toggleAccessibilityMenu() {
        document.getElementById('accessibility-menu').classList.toggle('hidden');
    }

    function changeFontSize(action) {
        currentFontSize += (action * 5);
        if (currentFontSize < 90) currentFontSize = 90;
        if (currentFontSize > 130) currentFontSize = 130;
        document.documentElement.style.fontSize = currentFontSize + '%';
        localStorage.setItem('f-size', currentFontSize);
    }

    function toggleContrast() {
        const body = document.body;
        body.classList.toggle('high-contrast');
        localStorage.setItem('contrast', body.classList.contains('high-contrast'));
    }

    function resetAccessibility() {
        currentFontSize = 100;
        document.documentElement.style.fontSize = '100%';
        document.body.classList.remove('high-contrast');
        localStorage.clear();
    }

    // Zamykanie menu po kliknięciu poza widgetem
    document.addEventListener('click', (e) => {
        const w = document.getElementById('accessibility-widget');
        if (!w.contains(e.target)) document.getElementById('accessibility-menu').classList.add('hidden');
    });
</script>
<script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>