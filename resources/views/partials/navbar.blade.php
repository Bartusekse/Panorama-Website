<nav id="main-nav-container" class="fixed top-0 left-0 w-full z-[100] bg-white border-b border-slate-100 shadow-sm transition-transform duration-300 translate-y-0">
    <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between bg-white relative z-[110]">

        <!-- LOGO PANORAMA -->
        <a href="/" class="flex-shrink-0">
            <img src="{{ asset('panorama-logo.png') }}" alt="Logo Panoramy" class="h-10 w-auto">
        </a>

        <!-- Nawigacja desktopowa -->
        <div class="hidden lg:flex items-center gap-2 bg-slate-50 p-1.5 rounded-2xl" id="main-nav">
            <a href="/" class="px-5 py-2 text-sm font-bold {{ request()->is('/') ? 'bg-white shadow-sm rounded-xl text-[#E67E22]' : 'text-slate-500 hover:text-slate-800' }}">Start</a>
            <a href="/plan-centrum" class="px-5 py-2 text-sm font-bold {{ request()->is('plan-centrum') ? 'bg-white shadow-sm rounded-xl text-[#E67E22]' : 'text-slate-500 hover:text-slate-800' }}">Plan centrum</a>
            <a href="/sklepy" class="px-5 py-2 text-sm font-bold {{ request()->is('sklepy*') ? 'bg-white shadow-sm rounded-xl text-[#E67E22]' : 'text-slate-500 hover:text-slate-800' }}">Sklepy</a>
            <a href="/promocje" class="px-5 py-2 text-sm font-bold {{ request()->is('promocje*') ? 'bg-white shadow-sm rounded-xl text-[#E67E22]' : 'text-slate-500 hover:text-slate-800' }}">Promocje</a>
            <a href="/kontakt" class="px-5 py-2 text-sm font-bold {{ request()->is('kontakt') ? 'bg-white shadow-sm rounded-xl text-[#E67E22]' : 'text-slate-500 hover:text-slate-800' }}">Kontakt</a>
        </div>

        <!-- Ikony social media (tylko desktop) + hamburger -->
        <div class="flex items-center gap-4">
            <div class="hidden lg:flex items-center gap-3">
                <a href="https://www.facebook.com/panorama.wlkp/?locale=pl_PL" class="text-slate-500 hover:text-[#E67E22] transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879v-6.99h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.99C18.343 21.128 22 16.991 22 12z"/></svg>
                </a>
                <a href="#" class="text-slate-500 hover:text-[#E67E22] transition-colors">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                </a>
            </div>
            <button id="mobile-toggle" class="lg:hidden p-2.5 text-slate-800 hover:bg-slate-50 rounded-xl transition-colors">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Menu mobilne (z ikonami social media) -->
    <div id="mobile-dropdown" class="absolute top-full left-0 w-full bg-white border-b border-slate-100 shadow-2xl transition-all duration-500 -translate-y-[110%] opacity-0 pointer-events-none z-[90]">
        <div class="max-w-7xl mx-auto px-6 py-10 flex flex-col gap-3 font-bold text-xl">
            <a href="/" class="p-5 hover:bg-slate-50 rounded-2xl transition-all {{ request()->is('/') ? 'text-[#E67E22]' : 'text-slate-800' }}">Start</a>
            <a href="/plan-centrum" class="p-5 hover:bg-slate-50 rounded-2xl transition-all {{ request()->is('plan-centrum') ? 'text-[#E67E22]' : 'text-slate-800' }}">Plan centrum</a>
            <a href="/sklepy" class="p-5 hover:bg-slate-50 rounded-2xl transition-all {{ request()->is('sklepy*') ? 'text-[#E67E22]' : 'text-slate-800' }}">Sklepy</a>
            <a href="/promocje" class="p-5 hover:bg-slate-50 rounded-2xl transition-all {{ request()->is('promocje*') ? 'text-[#E67E22]' : 'text-slate-800' }}">Promocje</a>
            <a href="/kontakt" class="p-5 hover:bg-slate-50 rounded-2xl transition-all {{ request()->is('kontakt') ? 'text-[#E67E22]' : 'text-slate-800' }}">Kontakt</a>
            <div class="flex justify-center gap-6 pt-6 border-t border-slate-100 mt-2">
                <a href="https://www.facebook.com/panorama.wlkp/?locale=pl_PL" class="text-slate-500 hover:text-[#E67E22] transition-colors">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879v-6.99h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.99C18.343 21.128 22 16.991 22 12z"/></svg>
                </a>
                <a href="#" class="text-slate-500 hover:text-[#E67E22] transition-colors">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                </a>
            </div>
        </div>
    </div>
</nav>

<div class="h-20"></div>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const header = document.getElementById('main-nav-container');
    const toggleBtn = document.getElementById('mobile-toggle');
    const dropdown = document.getElementById('mobile-dropdown');

    let lastScrollY = window.scrollY;

    window.addEventListener('scroll', () => {
        const currentScrollY = window.scrollY;
        if (dropdown.classList.contains('translate-y-0')) return;

        if (currentScrollY > lastScrollY && currentScrollY > 100) {
            header.classList.add('-translate-y-full');
            header.classList.remove('translate-y-0', 'shadow-sm');
        } else {
            header.classList.add('translate-y-0');
            header.classList.remove('-translate-y-full');
            if (currentScrollY > 20) {
                header.classList.add('shadow-md');
            } else {
                header.classList.remove('shadow-md');
                header.classList.add('shadow-sm');
            }
        }
        lastScrollY = currentScrollY;
    });

    toggleBtn.addEventListener('click', () => {
        const isOpen = dropdown.classList.contains('translate-y-0');
        if (isOpen) {
            dropdown.classList.remove('translate-y-0', 'opacity-100', 'pointer-events-auto');
            dropdown.classList.add('-translate-y-[110%]', 'opacity-0', 'pointer-events-none');
        } else {
            dropdown.classList.remove('-translate-y-[110%]', 'opacity-0', 'pointer-events-none');
            dropdown.classList.add('translate-y-0', 'opacity-100', 'pointer-events-auto');
            header.classList.add('translate-y-0');
            header.classList.remove('-translate-y-full');
        }
    });
});
</script>