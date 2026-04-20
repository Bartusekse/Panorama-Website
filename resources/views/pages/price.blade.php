@extends('layouts.app')

@section('content')

<section id="wycena" class="py-32 bg-slate-50 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-10 md:px-16 relative z-10">

        {{-- Niebieski Badge nad nagłówkiem --}}
<div class="inline-flex items-center gap-3 px-5 py-2 rounded-full bg-brand-500/10 border border-brand-500/20 mb-8 reveal">
    {{-- Mała pulsująca kropka --}}
    <span class="relative flex h-2 w-2">
      <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-brand-400 opacity-75"></span>
      <span class="relative inline-flex rounded-full h-2 w-2 bg-brand-500"></span>
    </span>
    {{-- Tekst --}}
    <span class="text-[10px] font-black text-brand-600 uppercase tracking-[0.3em] italic">
        Real-time Infrastructure
    </span>
</div>

        {{-- NAGŁÓWEK SEKCJI --}}
        <div class="reveal mb-20">
            <h2 class="text-5xl lg:text-7xl font-[900] text-slate-900 tracking-tighter leading-none mb-6 uppercase">
                Skonfiguruj <br>
                <span class="text-brand-600 italic uppercase">swoją moc.</span>
            </h2>
            <p class="text-slate-500 font-black uppercase tracking-[0.3em] text-[10px]">Parametry dobierane w czasie rzeczywistym</p>
        </div>

        {{-- GŁÓWNY GRID 12 KOLUMN --}}
        <div class="grid lg:grid-cols-12 gap-16 items-start">

            {{-- LEWA KOLUMNA (8/12) --}}
            <div class="lg:col-span-8 space-y-10">

                {{-- KARTA SUWAKA --}}
                <div class="bg-white p-12 rounded-[3.5rem] shadow-sm border border-slate-100 transition-all duration-500 hover:shadow-md">
                    <div class="flex justify-between items-end mb-12">
                        <div>
                            <span id="display-tier" class="text-brand-600 font-black text-[10px] uppercase tracking-[0.3em] mb-2 block italic">Wybierz Pakiet</span>
                            <div class="flex items-baseline gap-2">
                                <span id="display-gb" class="text-6xl font-[900] text-slate-900 tracking-tighter italic leading-none">25</span>
                                <span class="text-2xl font-black text-brand-600 italic uppercase">GB NVMe</span>
                            </div>
                        </div>
                        <div class="text-right hidden md:block">
                            <span class="text-[10px] font-black text-green-500 uppercase tracking-widest bg-green-50 px-4 py-2 rounded-full italic border border-green-100">Dostępny od ręki</span>
                        </div>
                    </div>

                    <input type="range" id="gb-slider" min="0" max="3" step="1" value="1"
                           class="w-full h-3 bg-slate-100 rounded-full appearance-none cursor-pointer accent-brand-600 mb-8"
                           oninput="updatePrice()">

                    <div class="flex justify-between px-2 text-[10px] font-black text-slate-400 uppercase italic tracking-widest">
                        <span>Start</span>
                        <span>Pro</span>
                        <span>Business</span>
                        <span>Enterprise</span>
                    </div>
                </div>

                {{-- SEKCOJA DODATKÓW --}}
                <div class="grid md:grid-cols-2 gap-6">
                    {{-- DODATEK 1: BACKUP --}}
                    <label class="group cursor-pointer">
                        <input type="checkbox" id="addon-backup" class="peer hidden" onchange="updatePrice()">
                        <div class="p-10 rounded-[2.5rem] bg-white border-2 border-slate-100 peer-checked:border-brand-600 peer-checked:bg-brand-50/30 transition-all duration-300 shadow-sm h-full">
                            <h4 class="font-[900] text-slate-900 uppercase text-[13px] tracking-wider mb-2 group-hover:text-brand-600 transition-colors">
                                Backup Premium (+50zł)
                            </h4>
                            <p class="text-[11px] text-slate-600 font-bold uppercase tracking-widest leading-relaxed">
                                Retencja danych do 30 dni w LCC Gorzów
                            </p>
                        </div>
                    </label>

                    {{-- DODATEK 2: DEDYKOWANE IP --}}
                    <label class="group cursor-pointer">
                        <input type="checkbox" id="addon-ip" class="peer hidden" onchange="updatePrice()">
                        <div class="p-10 rounded-[2.5rem] bg-white border-2 border-slate-100 peer-checked:border-brand-600 peer-checked:bg-brand-50/30 transition-all duration-300 shadow-sm h-full">
                            <h4 class="font-[900] text-slate-900 uppercase text-[13px] tracking-wider mb-2 group-hover:text-brand-600 transition-colors">
                                Dedykowane IP (+100zł)
                            </h4>
                            <p class="text-[11px] text-slate-600 font-bold uppercase tracking-widest leading-relaxed">
                                Własna reputacja wysyłkowa domeny
                            </p>
                        </div>
                    </label>
                </div>

                {{-- FORMULARZ DANYCH --}}
                <div class="bg-white p-12 rounded-[3.5rem] border border-slate-100 shadow-sm">
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-[0.3em] mb-8 italic">Dane do aktywacji usługi</h3>
                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="space-y-3">
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-4">Adres e-mail</label>
                            <input type="email" placeholder="biuro@twoja-firma.pl"
                                   class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-5 text-slate-900 focus:outline-none focus:border-brand-500 focus:bg-white transition-all font-bold text-sm">
                        </div>
                        <div class="space-y-3">
                            <label class="text-[9px] font-black text-slate-400 uppercase tracking-widest ml-4">Telefon kontaktowy</label>
                            <input type="tel" placeholder="+48 000 000 000"
                                   class="w-full bg-slate-50 border border-slate-100 rounded-2xl px-6 py-5 text-slate-900 focus:outline-none focus:border-brand-500 focus:bg-white transition-all font-bold text-sm">
                        </div>
                    </div>
                </div>
            </div>

            {{-- PRAWA KOLUMNA: PODSUMOWANIE STICKY (4/12) --}}
            <div class="lg:col-span-4 h-full">
                <div class="sticky top-32 bg-slate-900 rounded-[3.5rem] p-12 shadow-2xl shadow-slate-900/40 border border-white/5 overflow-hidden">
                    {{-- Efekt poświaty --}}
                    <div class="absolute top-0 right-0 w-32 h-32 bg-brand-600/20 blur-3xl rounded-full"></div>

                    <div class="relative z-10">
                        <h4 class="text-[10px] font-black text-slate-500 uppercase tracking-[0.4em] mb-12 italic border-b border-white/10 pb-4">Aktualna Wycena</h4>

                        <div class="space-y-6 mb-16">
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-black text-white/50 uppercase tracking-widest">Plan:</span>
                                <span id="summary-tier" class="text-white font-black italic uppercase text-xs tracking-tighter underline decoration-brand-500 underline-offset-8 decoration-2">Pro Cloud</span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span class="text-[10px] font-black text-white/50 uppercase tracking-widest">Zasoby:</span>
                                <span id="summary-gb" class="text-white font-black italic text-xs tracking-tighter">25 GB NVMe</span>
                            </div>
                        </div>

                        <div class="mb-12">
                            <p class="text-[9px] font-black text-slate-500 uppercase tracking-widest mb-2 italic uppercase">Szacunkowa cena netto / rok</p>
                            <div class="flex items-baseline gap-2">
                                <span id="total-price" class="text-7xl font-[900] text-white tracking-tighter italic">199</span>
                                <span class="text-brand-500 font-black text-xl italic uppercase">zł</span>
                            </div>
                        </div>

                        <button class="w-full py-6 bg-brand-600 hover:bg-brand-500 text-white rounded-2xl font-black uppercase text-[10px] tracking-[0.3em] transition-all shadow-xl shadow-brand-600/30 active:scale-95 group">
                            Aktywuj Serwer
                            <svg class="w-4 h-4 inline-block ml-2 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div> {{-- Koniec Prawej Kolumny --}}

        </div> {{-- Koniec Gridu --}}
    </div> {{-- Koniec Kontenera --}}
</section>
<script>
// Dane: [GB, Cena, Nazwa Pakietu]
const plans = [
    [5, 99, "Start Cloud"],
    [25, 199, "Pro Cloud"],
    [100, 399, "Business Cloud"],
    [500, 999, "Enterprise Cloud"]
];

function updatePrice() {
    const slider = document.getElementById('gb-slider');
    const displayGb = document.getElementById('display-gb');
    const displayTier = document.getElementById('display-tier');
    const summaryGb = document.getElementById('summary-gb');
    const summaryTier = document.getElementById('summary-tier');
    const totalPrice = document.getElementById('total-price');
    const addonBackup = document.getElementById('addon-backup');
    const addonIp = document.getElementById('addon-ip');

    const planIndex = slider.value;
    const currentPlan = plans[planIndex];

    let baseGb = currentPlan[0];
    let basePrice = currentPlan[1];
    let tierName = currentPlan[2];

    if(addonBackup.checked) basePrice += 50;
    if(addonIp.checked) basePrice += 100;

    displayGb.innerText = baseGb;
    displayTier.innerText = tierName;
    summaryGb.innerText = baseGb + " GB NVMe";
    summaryTier.innerText = tierName;
    totalPrice.innerText = basePrice;
}

// Inicjalizacja przy ładowaniu
window.onload = updatePrice;
</script>
@endsection
