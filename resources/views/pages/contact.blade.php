@extends('layouts.app')

@section('title', 'Kontakt - Panorama Gorzów')

@section('content')
<div class="bg-white">

    {{-- Nagłówek strony (spójny ze sklepami i promocjami) --}}
    <div class="border-b border-slate-100 bg-white">
        <div class="max-w-7xl mx-auto px-6 py-12 md:py-16">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-slate-800 tracking-tight leading-tight">
                    <span class="text-[#E67E22] relative inline-block">
                        Kontakt
                        <svg class="absolute -bottom-2 left-0 w-full h-2 text-[#E67E22]/30" viewBox="0 0 200 8" preserveAspectRatio="none">
                            <path d="M0,4 Q25,0 50,4 T100,4 T150,4 T200,4" stroke="currentColor" fill="none" stroke-width="2"/>
                        </svg>
                    </span>
                    <span class="text-slate-800"> z nami</span>
                </h1>
                <p class="text-slate-500 text-lg md:text-xl mt-4 max-w-2xl">
                    Jesteśmy tu, by pomóc. Napisz do nas, zadzwoń lub odwiedź nas osobiście.
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-16 md:py-24">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20">

            {{-- Lewa kolumna: dane kontaktowe --}}
            <div>
                <h2 class="text-3xl md:text-4xl font-black text-slate-800 mb-6">
                    <span class="relative inline-block">
                        Dane kontaktowe
                        <svg class="absolute -bottom-2 left-0 w-full h-2 text-[#E67E22]/30" viewBox="0 0 200 8" preserveAspectRatio="none">
                            <path d="M0,4 Q25,0 50,4 T100,4 T150,4 T200,4" stroke="currentColor" fill="none" stroke-width="2"/>
                        </svg>
                    </span>
                </h2>
                <p class="text-slate-500 mb-10 text-lg">
                    Skontaktuj się z nami w dowolny sposób. Odpowiadamy tak szybko, jak to możliwe.
                </p>

                <div class="space-y-8">
                    {{-- Adres --}}
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-[#E67E22]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800 text-lg mb-1">Adres</h3>
                            <p class="text-slate-600">ul. Górczyńska 23<br>66-400 Gorzów Wielkopolski</p>
                        </div>
                    </div>

                    {{-- Telefon --}}
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-[#E67E22]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800 text-lg mb-1">Telefon</h3>
                            <p class="text-slate-600"><a href="tel:+48957286186" class="hover:text-[#E67E22] transition-colors">+48 95 728 61 86</a></p>
                            <p class="text-slate-500 text-sm mt-1">(poniedziałek – sobota, 10:00 – 21:00)</p>
                        </div>
                    </div>

                    {{-- Email --}}
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-[#E67E22]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800 text-lg mb-1">E-mail</h3>
                            <p class="text-slate-600"><a href="mailto:panorama.gorzow@gmail.com" class="hover:text-[#E67E22] transition-colors">panorama.gorzow@gmail.com</a></p>
                            <p class="text-slate-500 text-sm mt-1">Odpowiadamy w ciągu 24h</p>
                        </div>
                    </div>

                    {{-- Godziny otwarcia --}}
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-[#E67E22]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800 text-lg mb-1">Godziny otwarcia</h3>
                            <p class="text-slate-600">Poniedziałek – Sobota: 10:00 – 21:00</p>
                            <p class="text-slate-600">Niedziele handlowe: 10:00 – 20:00</p>
                        </div>
                    </div>

                    {{-- Social media --}}
                    <div class="flex items-start gap-5">
                        <div class="w-12 h-12 bg-slate-100 rounded-2xl flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6 text-[#E67E22]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-black text-slate-800 text-lg mb-3">Media społecznościowe</h3>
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
                </div>
            </div>

            {{-- Prawa kolumna: formularz kontaktowy --}}
            <div>
                <h2 class="text-3xl md:text-4xl font-black text-slate-800 mb-6">
                    <span class="relative inline-block">
                        Napisz do nas
                        <svg class="absolute -bottom-2 left-0 w-full h-2 text-[#E67E22]/30" viewBox="0 0 200 8" preserveAspectRatio="none">
                            <path d="M0,4 Q25,0 50,4 T100,4 T150,4 T200,4" stroke="currentColor" fill="none" stroke-width="2"/>
                        </svg>
                    </span>
                </h2>
                <p class="text-slate-500 mb-10 text-lg">
                    Masz pytanie? Wypełnij formularz, a skontaktujemy się z Tobą najszybciej jak to możliwe.
                </p>

                <form action="#" method="POST" class="space-y-6" @submit.prevent="alert('Dziękujemy za wiadomość! Skontaktujemy się wkrótce.')">
                    @csrf
                    <div>
                        <label for="name" class="block text-slate-700 font-semibold mb-2">Imię i nazwisko *</label>
                        <input type="text" id="name" name="name" required class="w-full px-5 py-3 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#E67E22] focus:border-transparent transition">
                    </div>
                    <div>
                        <label for="email" class="block text-slate-700 font-semibold mb-2">Adres e-mail *</label>
                        <input type="email" id="email" name="email" required class="w-full px-5 py-3 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#E67E22] focus:border-transparent transition">
                    </div>
                    <div>
                        <label for="subject" class="block text-slate-700 font-semibold mb-2">Temat *</label>
                        <input type="text" id="subject" name="subject" required class="w-full px-5 py-3 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#E67E22] focus:border-transparent transition">
                    </div>
                    <div>
                        <label for="message" class="block text-slate-700 font-semibold mb-2">Wiadomość *</label>
                        <textarea id="message" name="message" rows="5" required class="w-full px-5 py-3 border border-slate-200 rounded-2xl focus:outline-none focus:ring-2 focus:ring-[#E67E22] focus:border-transparent transition resize-none"></textarea>
                    </div>
                    <button type="submit" class="w-full md:w-auto bg-[#E67E22] hover:bg-[#D35400] text-white font-bold py-3 px-8 rounded-full transition-all shadow-md">
                        Wyślij wiadomość
                    </button>
                    <p class="text-xs text-slate-400 mt-4">* Pola wymagane</p>
                </form>
            </div>
        </div>
    </div>

    {{-- Mapa Google --}}
    <div class="w-full h-[450px] mt-8">
        <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2406.1234567890123!2d15.2400!3d52.7400!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4704d5c1f5a1a1a1%3A0x0!2sul.%20G%C3%B3rczy%C5%84ska%2023%2C%2066-400%20Gorz%C3%B3w%20Wielkopolski!5e0!3m2!1spl!2spl!4v1234567890123" 
            width="100%" 
            height="100%" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>

    {{-- Sekcja dojazdu / parking --}}
    <div class="bg-slate-50 py-16">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h2 class="text-2xl md:text-3xl font-black text-slate-800 mb-4">
                Jak do nas dotrzeć?
            </h2>
            <p class="text-slate-500 max-w-2xl mx-auto mb-8">
                Panorama znajduje się przy ul. Górczyńskiej 23, tuż przy głównych drogach dojazdowych. Darmowy parking dla ponad 100 samochodów.
            </p>
            <div class="flex flex-wrap justify-center gap-4">
                <div class="bg-white rounded-2xl px-6 py-4 shadow-sm flex items-center gap-3">
                    <svg class="w-6 h-6 text-[#E67E22]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"/></svg>
                    <span class="text-slate-700 font-medium">Ponad 100 miejsc parkingowych</span>
                </div>
                <div class="bg-white rounded-2xl px-6 py-4 shadow-sm flex items-center gap-3">
                    <svg class="w-6 h-6 text-[#E67E22]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/></svg>
                    <span class="text-slate-700 font-medium">Wejścia od ul. Górczyńskiej</span>
                </div>
                <div class="bg-white rounded-2xl px-6 py-4 shadow-sm flex items-center gap-3">
                    <svg class="w-6 h-6 text-[#E67E22]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    <span class="text-slate-700 font-medium">Dostępny dla osób niepełnosprawnych</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection