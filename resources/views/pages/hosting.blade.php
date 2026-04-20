@extends('layouts.app')

@section('content')
<div class="bg-white">
<div class="relative overflow-hidden">
    {{-- GRADIENT PRZEJŚCIOWY: Startujemy od czystej bieli (pod Twój header) --}}
    <div class="absolute inset-0 bg-gradient-to-b from-white via-slate-50 to-slate-900 -z-20"></div>

    {{-- Subtelne poświaty - odsunięte niżej, żeby nie brudzić bieli na górze --}}
    <div class="absolute top-40 right-0 w-[600px] h-[600px] bg-brand-200/20 blur-[120px] rounded-full -z-10"></div>

    <section class="relative pt-32 pb-24 px-6">
        <div class="max-w-7xl mx-auto">
            <div class="grid lg:grid-cols-2 gap-16 items-center">

                {{-- LEWA STRONA: Treść --}}
                <div class="reveal">
                    {{-- Badge: Ciemniejszy błękit dla kontrastu na jasnym tle --}}
                    <div class="inline-flex items-center gap-3 bg-brand-600 px-5 py-2.5 rounded-full text-[11px] font-black text-white uppercase tracking-[0.2em] mb-10 shadow-lg shadow-brand-600/20">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                        </span>
                        Infrastruktura Pure NVMe
                    </div>

                    {{-- TYTUŁ: Teraz czarny (text-slate-900), aby był idealnie widoczny na bieli --}}
                    <h1 class="text-5xl lg:text-8xl font-[900] text-slate-900 mb-8 tracking-tighter leading-[0.95]">
                        Hosting bez <br>
                        <span class="text-transparent bg-clip-text bg-gradient-to-r from-brand-600 to-blue-500 italic">kompromisów.</span>
                    </h1>

                    {{-- Opis: Ciemniejszy szary dla lepszej czytelności --}}
                    <p class="text-slate-600 text-lg font-medium mb-12 max-w-lg leading-relaxed">
                        Przestań czekać na ładowanie strony. Wykorzystaj moc macierzy <span class="text-brand-600 font-black tracking-tight uppercase text-sm">RAID 10 NVMe</span> zlokalizowanych fizycznie w Gorzowie Wlkp.
                    </p>

                    <div class="flex flex-wrap gap-6 items-center">
                        <a href="#cennik" class="bg-brand-600 hover:bg-brand-500 text-white px-10 py-5 rounded-2xl font-black text-xs uppercase tracking-widest transition-all shadow-xl shadow-brand-600/20 active:scale-95">
                            Wybierz Pakiet
                        </a>
                        <div class="flex items-center gap-3">
                            <div class="w-2.5 h-2.5 rounded-full bg-green-500 shadow-[0_0_10px_rgba(34,197,94,0.4)] animate-pulse"></div>
                            <span class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em]">Dostępność 99.9%</span>
                        </div>
                    </div>
                </div>

                {{-- PRAWA STRONA: Visual Tech Card (Karta zostaje ciemna - daje efekt głębi) --}}
                <div class="reveal relative hidden lg:block">
                    <div class="relative z-10 bg-slate-900 p-1.5 rounded-[4rem] shadow-[0_50px_100px_-20px_rgba(0,0,0,0.2)] rotate-2 hover:rotate-0 transition-all duration-700">
                        <div class="bg-slate-900 rounded-[3.8rem] p-12 overflow-hidden relative border border-white/10">

                            <div class="flex justify-between items-center mb-12 relative z-10">
                                <div class="w-14 h-14 bg-brand-600 rounded-2xl flex items-center justify-center shadow-lg shadow-brand-600/40">
                                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                </div>
                                <div class="text-right">
                                    <p class="text-[10px] font-black text-slate-500 uppercase tracking-widest leading-none mb-1">Performance</p>
                                    <p class="text-brand-400 font-bold text-xs uppercase italic">LCC Gorzów DC</p>
                                </div>
                            </div>

                            <div class="space-y-8 relative z-10">
                                <div class="grid grid-cols-2 gap-6">
                                    <div class="p-5 bg-white/5 border border-white/5 rounded-[2rem]">
                                        <p class="text-[9px] font-black text-slate-500 uppercase mb-2 tracking-widest">TTFB Response</p>
                                        <p class="text-2xl font-black text-white tracking-tighter">< 0.08s</p>
                                    </div>
                                    <div class="p-5 bg-white/5 border border-white/5 rounded-[2rem]">
                                        <p class="text-[9px] font-black text-slate-500 uppercase mb-2 tracking-widest">Disk I/O</p>
                                        <p class="text-2xl font-black text-white tracking-tighter">Pure NVMe</p>
                                    </div>
                                </div>

                                <div class="pt-4 border-t border-white/5">
                                    <div class="flex justify-between text-[10px] font-black text-slate-500 uppercase mb-3">
                                        <span>Server Load Capacity</span>
                                        <span class="text-brand-400">Optymalny</span>
                                    </div>
                                    <div class="h-1.5 bg-white/5 rounded-full overflow-hidden">
                                        <div class="w-[35%] h-full bg-brand-500"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
</div>

<section class="py-24 bg-white relative">
    <div class="max-w-7xl mx-auto px-6">

        {{-- Nagłówek sekcji - Bardzo wyraźny --}}
        <div class="reveal mb-32 border-l-8 border-brand-600 pl-8">
            <h2 class="text-5xl lg:text-7xl font-[900] text-slate-900 tracking-tighter leading-none mb-4 uppercase">
                Infrastruktura <br>
                <span class="text-brand-600 italic font-black">Nowej Generacji.</span>
            </h2>
            <p class="text-slate-500 font-bold uppercase tracking-[0.3em] text-xs">Dlaczego warto wybrać LCC Go Cloud?</p>
        </div>

        <div class="space-y-32">

            {{-- Punkt 1: NVMe - Kontrastowy kafel --}}
            <div class="grid lg:grid-cols-2 gap-20 items-center reveal">
                <div class="order-2 lg:order-1">
                    <span class="text-brand-600 font-[900] text-sm uppercase tracking-widest block mb-4 italic underline decoration-4 underline-offset-8">Prędkość zapisu</span>
                    <h3 class="text-4xl lg:text-5xl font-[900] text-slate-900 mb-8 tracking-tighter uppercase">Ultra NVMe <br> RAID 10</h3>
                    <p class="text-slate-700 text-xl font-medium leading-relaxed max-w-lg">
                        Nasza infrastruktura opiera się wyłącznie na dyskach **Pure NVMe**. To nie są zwykłe dyski SSD – to technologia, która eliminuje wąskie gardła. Twoja strona ładuje się w ułamku sekundy.
                    </p>
                </div>
                {{-- Ciemny kafel dla kontrastu --}}
                <div class="order-1 lg:order-2 bg-slate-900 p-16 rounded-[4rem] shadow-2xl relative overflow-hidden group">
                    <div class="absolute top-0 right-0 w-32 h-32 bg-brand-600/20 blur-3xl rounded-full"></div>
                    <div class="relative z-10">
                        <span class="text-brand-500 text-8xl font-[900] italic tracking-tighter block mb-2 group-hover:scale-110 transition-transform duration-500">25x</span>
                        <p class="text-white font-[900] uppercase text-sm tracking-[0.3em] border-t border-white/10 pt-6">Szybciej niż standard</p>
                    </div>
                </div>
            </div>

            {{-- Punkt 2: Lokalizacja - Niebieski kafel --}}
            <div class="grid lg:grid-cols-2 gap-20 items-center reveal">
                <div class="bg-brand-600 p-16 rounded-[4rem] shadow-2xl shadow-brand-600/30 text-white relative overflow-hidden">
                    <div class="absolute -bottom-10 -left-10 w-40 h-40 bg-white/10 blur-3xl rounded-full"></div>
                    <span class="text-6xl font-[900] italic tracking-tighter block mb-4 uppercase">Gorzów</span>
                    <p class="text-white font-[900] uppercase text-sm tracking-[0.3em] opacity-80 border-t border-white/20 pt-6">Centrum Danych Regionu</p>
                </div>
                <div>
                    <span class="text-brand-600 font-[900] text-sm uppercase tracking-widest block mb-4 italic underline decoration-4 underline-offset-8">Bezpieczeństwo RODO</span>
                    <h3 class="text-4xl lg:text-5xl font-[900] text-slate-900 mb-8 tracking-tighter uppercase">Twoje dane <br> zostają u nas.</h3>
                    <p class="text-slate-700 text-xl font-medium leading-relaxed max-w-lg">
                        Lokalizacja w **Lubuskim Centrum Cyfryzacji** to gwarancja najniższych opóźnień. Nie wysyłamy Twoich danych za ocean. Wszystko odbywa się zgodnie z polskim prawem, blisko Ciebie.
                    </p>
                </div>
            </div>

            {{-- Punkt 3: Support - Ciemny kafel --}}
            <div class="grid lg:grid-cols-2 gap-20 items-center reveal">
                <div>
                    <span class="text-brand-600 font-[900] text-sm uppercase tracking-widest block mb-4 italic underline decoration-4 underline-offset-8">Wsparcie 24/7</span>
                    <h3 class="text-4xl lg:text-5xl font-[900] text-slate-900 mb-8 tracking-tighter uppercase">Ludzie, <br> nie automaty.</h3>
                    <p class="text-slate-700 text-xl font-medium leading-relaxed max-w-lg">
                        Nasz zespół techniczny jest dostępny na miejscu. W razie problemów nie czekasz na odpowiedź z Indii czy USA. Masz dostęp do inżynierów, którzy znają Twój serwer na wylot.
                    </p>
                </div>
                <div class="bg-slate-900 p-16 rounded-[4rem] text-center shadow-2xl border-b-8 border-brand-600">
                    <div class="flex items-center justify-center gap-4 mb-4">
                        <div class="w-4 h-4 rounded-full bg-green-500 animate-pulse shadow-[0_0_15px_rgba(34,197,94,0.6)]"></div>
                        <span class="text-white text-7xl font-[900] italic tracking-tighter uppercase">99.9%</span>
                    </div>
                    <p class="text-brand-500 font-[900] uppercase text-sm tracking-[0.3em] pt-4">Gwarancja Uptime</p>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
