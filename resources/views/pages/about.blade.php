{{-- 1. Musisz wskazać, z którego szablonu korzystasz (tam gdzie masz @yield) --}}
@extends('layouts.app')

@section('content')
 <section id="o-nas" class="py-24 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-20 items-stretch"> {{-- items-stretch wyrównuje wysokość kolumn --}}

            {{-- LEWA STRONA: Treść --}}
            <div class="reveal flex flex-col justify-center">
                <div class="inline-flex items-center gap-2 bg-brand-50 px-4 py-1.5 rounded-full text-[11px] font-black text-brand-600 uppercase tracking-[0.15em] mb-8 w-fit">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-500 animate-pulse"></span>
                    Poznaj nas bliżej
                </div>

                <h2 class="text-4xl lg:text-5xl font-[900] text-slate-900 mb-8 leading-[1.1] tracking-tighter">
                    Budujemy cyfrową przyszłość <br>
                    <span class="text-brand-500 italic">w sercu Lubuskiego.</span>
                </h2>

                <div class="space-y-6 mb-10">
                    <p class="text-slate-600 leading-relaxed font-medium">
                        Lubuskie Centrum Cyfryzacji Go Cloud to nie tylko dostawca hostingu. To inicjatywa mająca na celu dostarczanie najwyższej klasy technologii serwerowych bezpośrednio dla lokalnych przedsiębiorców, instytucji i twórców.
                    </p>
                    <p class="text-slate-600 leading-relaxed font-medium">
                        Wierzymy, że sukces to połączenie globalnych standardów z lokalnym wsparciem. Nasza infrastruktura oparta jest na <span class="text-slate-900 font-bold">najszybszych dyskach NVMe</span>, a nasze serce bije tutaj – w Gorzowie.
                    </p>
                </div>

                <div class="grid sm:grid-cols-2 gap-8">
                    <div class="flex items-center gap-4 group">
                        <div class="w-12 h-12 shrink-0 bg-slate-50 rounded-2xl flex items-center justify-center text-brand-500 group-hover:bg-brand-500 group-hover:text-white transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 text-sm uppercase tracking-tight">Lokalne dane</h4>
                            <p class="text-xs text-slate-500 font-medium">Serwery w Gorzowie Wlkp.</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-4 group">
                        <div class="w-12 h-12 shrink-0 bg-slate-50 rounded-2xl flex items-center justify-center text-brand-500 group-hover:bg-brand-500 group-hover:text-white transition-all duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                            </svg>
                        </div>
                        <div>
                            <h4 class="font-black text-slate-900 text-sm uppercase tracking-tight">Szybka reakcja</h4>
                            <p class="text-xs text-slate-500 font-medium">Support dostępny na miejscu.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- PRAWA STRONA: Karta Wizualna --}}
            <div class="relative reveal flex items-center justify-center lg:justify-end">
                {{-- Dekoracyjne tła --}}
                <div class="absolute -top-10 -right-10 w-72 h-72 bg-brand-200/40 blur-[100px] rounded-full -z-10"></div>
                <div class="absolute -bottom-10 -left-10 w-72 h-72 bg-blue-200/30 blur-[100px] rounded-full -z-10"></div>

                <div class="relative z-10 bg-slate-900 p-2 rounded-[3.5rem] shadow-2xl rotate-2 hover:rotate-0 transition-all duration-700 w-full max-w-md">
                    <div class="bg-gradient-to-br from-slate-800 to-slate-900 rounded-[3rem] p-10 text-white relative overflow-hidden">
                        {{-- Szklany element wewnątrz --}}
                        <div class="absolute top-0 right-0 w-32 h-32 bg-brand-500/10 blur-3xl rounded-full"></div>

                        <div class="text-6xl font-[900] text-brand-500 mb-6 tracking-tighter">100%</div>
                        <h3 class="text-2xl font-[900] mb-8 italic leading-tight opacity-95 tracking-tight uppercase">
                            „Cyfryzacja to dla nas <span class="text-brand-400 font-black">misja</span>, a nie tylko biznes.”
                        </h3>

                        <div class="flex items-center gap-5 border-t border-white/10 pt-8 mt-10">
                            <div class="w-14 h-14 rounded-2xl bg-brand-500 flex items-center justify-center shadow-lg shadow-brand-500/20">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="white" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="font-black text-lg tracking-tight uppercase">Zespół Go Cloud</div>
                                <div class="text-xs text-brand-400 font-bold uppercase tracking-widest">Lubuskie Centrum Cyfryzacji</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

    <section class="py-24 bg-white overflow-hidden">
    <div class="max-w-7xl mx-auto px-6">

        {{-- Nagłówek sekcji --}}
        <div class="reveal mb-20">
            <h2 class="font-display text-5xl lg:text-6xl font-[900] text-slate-900 mb-6 tracking-tighter">
                Cyfrowe serce <span class="text-brand-500">Lubuskiego.</span>
            </h2>
            <p class="text-slate-500 max-w-2xl font-medium text-lg">
                Jesteśmy częścią lokalnego ekosystemu technologicznego. Naszą misją jest dostarczanie bezpiecznej infrastruktury IT dla biznesu i administracji w naszym regionie.
            </p>
        </div>

        {{-- Bento Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6">

            {{-- Główny kafel: Lokalizacja i Data Center --}}
            <div class="md:col-span-8 reveal group relative p-12 rounded-[3.5rem] bg-slate-900 overflow-hidden text-white shadow-2xl">
                <div class="absolute top-0 right-0 w-full h-full opacity-20 pointer-events-none">
                    <svg class="absolute right-0 top-0 h-full w-auto" viewBox="0 0 400 400" fill="none">
                        <circle cx="400" cy="0" r="400" stroke="url(#grad1)" stroke-width="2" />
                        <defs>
                            <linearGradient id="grad1" x1="0" y1="0" x2="400" y2="400" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#3b82f6" />
                                <stop offset="1" stop-color="#1d4ed8" stop-opacity="0" />
                            </linearGradient>
                        </defs>
                    </svg>
                </div>

                <div class="relative z-10 h-full flex flex-col justify-between">
                    <div>
                        <span class="inline-block px-4 py-1.5 rounded-full bg-brand-500 text-[10px] font-black uppercase tracking-widest mb-8">Nasza Infrastruktura</span>
                        <h3 class="text-4xl font-[900] mb-6 leading-tight tracking-tight">Twoje dane zostają <br><span class="text-brand-400">blisko Ciebie.</span></h3>
                        <p class="text-slate-300 max-w-md font-medium leading-relaxed">
                            W przeciwieństwie do globalnych korporacji, nasze serwery fizycznie znajdują się w Gorzowie Wielkopolskim. To gwarancja najniższych opóźnień i pełnej zgodności z polskimi przepisami o ochronie danych.
                        </p>
                    </div>
                    <div class="mt-12 flex gap-12 border-t border-white/10 pt-8">
                        <div>
                            <p class="text-3xl font-black text-white">99.9%</p>
                            <p class="text-xs text-slate-400 uppercase font-bold tracking-tighter">Uptime</p>
                        </div>
                        <div>
                            <p class="text-3xl font-black text-white">24/7</p>
                            <p class="text-xs text-slate-400 uppercase font-bold tracking-tighter">Monitoringu</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Kafel: Zespół i Wsparcie --}}
            <div class="md:col-span-4 reveal group p-10 rounded-[3.5rem] bg-brand-50 border border-brand-100 flex flex-col justify-center items-center text-center">
                <div class="w-20 h-20 bg-white rounded-3xl shadow-brand-sm flex items-center justify-center mb-6 group-hover:scale-110 transition-transform duration-500">
                    <svg class="w-10 h-10 text-brand-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h3 class="text-2xl font-[900] text-slate-900 mb-4 tracking-tight">Ludzie, nie boty.</h3>
                <p class="text-slate-600 text-sm font-medium leading-relaxed">
                    W LCC nie rozmawiasz z automatem. Nasz zespół techniczny jest dostępny na miejscu, gotowy pomóc Ci w konfiguracji lub migracji usług.
                </p>
            </div>

            {{-- Kafel: Misja (Eko/Region) --}}
            <div class="md:col-span-5 reveal group p-10 rounded-[3.5rem] border border-slate-100 bg-white hover:border-brand-200 transition-colors shadow-sm">
                <h3 class="text-xl font-black text-slate-900 mb-4 flex items-center gap-3">
                    <span class="w-2 h-8 bg-brand-500 rounded-full"></span>
                    Rozwój regionu
                </h3>
                <p class="text-slate-500 font-medium leading-relaxed">
                    Wspieramy lubuskie firmy w transformacji cyfrowej. Poprzez Go Cloud i LCC tworzymy przestrzeń dla innowacji, która napędza lokalną gospodarkę.
                </p>
            </div>

            {{-- Kafel: Bezpieczeństwo --}}
            <div class="md:col-span-7 reveal group p-10 rounded-[3.5rem] bg-slate-50 border border-slate-100 flex flex-col md:flex-row gap-8 items-center">
                <div class="flex-1">
                    <h3 class="text-xl font-black text-slate-900 mb-2">Bezpieczeństwo klasy Enterprise</h3>
                    <p class="text-slate-500 text-sm font-medium">Systemy przeciwpożarowe, redundantne zasilanie i fizyczna ochrona obiektów – Twoje serwery są u nas bezpieczne.</p>
                </div>
                <div class="grid grid-cols-2 gap-4 w-full md:w-auto">
                    <div class="p-4 bg-white rounded-2xl shadow-sm text-center">
                        <span class="text-xs font-black text-brand-600 uppercase">ISO 27001</span>
                    </div>
                    <div class="p-4 bg-white rounded-2xl shadow-sm text-center">
                        <span class="text-xs font-black text-brand-600 uppercase">GDPR Ready</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection {{-- TO JEST KLUCZOWE: musisz zamknąć sekcję --}}
