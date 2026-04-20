<footer class="w-full bg-white border-t border-slate-100 pt-16 pb-8 mt-auto">
    <div class="max-w-7xl mx-auto px-6 md:px-8">

        {{-- Główna sekcja stopki --}}
        <div class="flex flex-col lg:flex-row lg:justify-between lg:items-start gap-12 mb-12">

            {{-- Logo i krótki opis --}}
            <div class="w-full lg:w-1/3 text-center lg:text-left">
                <a href="/" class="inline-block transition-transform duration-300 hover:scale-105 mb-4">
                    <img src="{{ asset('panorama-logo.png') }}" alt="CH Panorama Gorzów" class="h-12 w-auto mx-auto lg:mx-0">
                </a>
            </div>

            {{-- Linki w dwóch kolumnach --}}
            <div class="grid grid-cols-2 gap-8 md:gap-12 lg:gap-16 w-full lg:w-auto">
                {{-- Kolumna 1: Informacje --}}
                <div>
                    <h4 class="text-slate-800 font-black text-sm uppercase tracking-wider mb-5">Informacje</h4>
                    <ul class="space-y-3 text-sm">
                        <li><a href="/" class="text-slate-500 hover:text-[#E67E22] transition-colors">Plan centrum</a></li>
                        <li><a href="/sklepy" class="text-slate-500 hover:text-[#E67E22] transition-colors">Lista sklepów</a></li>
                        <li><a href="/promocje" class="text-slate-500 hover:text-[#E67E22] transition-colors">Promocje</a></li>
                        <li><a href="/wydarzenia" class="text-slate-500 hover:text-[#E67E22] transition-colors">Aktualności</a></li>
                    </ul>
                </div>

                {{-- Kolumna 2: Kontakt i godziny --}}
                <div>
                    <h4 class="text-slate-800 font-black text-sm uppercase tracking-wider mb-5">Kontakt</h4>
                    <ul class="space-y-3 text-sm text-slate-500">
                        <li>ul. Górczyńska 23<br>66-400 Gorzów Wielkopolski</li>
                        <li><a href="tel:+48999999999" class="hover:text-[#E67E22] transition-colors">+48 123 456 789</a></li>
                        <li><a href="mailto:info@panoramagorzow.pl" class="hover:text-[#E67E22] transition-colors">info@panoramagorzow.pl</a></li>
                    </ul>
                    <div class="mt-5">
                        <h4 class="text-slate-800 font-black text-sm uppercase tracking-wider mb-3">Godziny otwarcia</h4>
                        <p class="text-slate-500 text-sm">Poniedziałek – Sobota: 10:00 – 21:00</p>
                        <p class="text-slate-500 text-sm mt-1">Niedziele handlowe: 10:00 – 20:00</p>
                    </div>
                </div>
            </div>

            {{-- Social media (na desktopie jako osobna kolumna) --}}
            <div class="hidden lg:block w-auto">
                <h4 class="text-slate-800 font-black text-sm uppercase tracking-wider mb-5">Znajdziesz nas</h4>
                <div class="flex gap-4">
                    <a href="https://www.facebook.com/panorama.wlkp/?locale=pl_PL" class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 hover:bg-[#E67E22] hover:text-white transition-all duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879v-6.99h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.99C18.343 21.128 22 16.991 22 12z"/></svg>
                    </a>
                    <a href="#" class="w-10 h-10 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 hover:bg-[#E67E22] hover:text-white transition-all duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                </div>
            </div>
        </div>

        {{-- Social media na urządzeniach mobilnych (widoczne tylko na tablet/telefon) --}}
        <div class="flex justify-center gap-6 pt-6 border-t border-slate-100 lg:hidden">
            <a href="https://www.facebook.com/panorama.wlkp/?locale=pl_PL" class="text-slate-500 hover:text-[#E67E22] transition-colors">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879v-6.99h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.99C18.343 21.128 22 16.991 22 12z"/></svg>
            </a>
            <a href="#" class="text-slate-500 hover:text-[#E67E22] transition-colors">
                <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
            </a>
        </div>

        {{-- Dolna belka --}}
        <div class="pt-8 mt-8 border-t border-slate-100 flex flex-col md:flex-row justify-between items-center gap-4 text-[11px] text-slate-400 font-medium">
            <p class="text-center md:text-left">
                &copy; {{ date('Y') }} Centrum Handlowe Panorama Gorzów. Wszelkie prawa zastrzeżone.
            </p>
            <div class="flex gap-6 uppercase tracking-wider">
                <a href="#" class="hover:text-[#E67E22] transition-colors">Polityka prywatności</a>
                <a href="#" class="hover:text-[#E67E22] transition-colors">Regulamin</a>
            </div>
        </div>
    </div>
</footer>