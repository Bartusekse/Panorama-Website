@extends('layouts.app')

@section('title', 'Sklepy - Panorama Gorzów')

@section('content')
<div class="bg-white">
    {{-- Nagłówek strony --}}
    <div class="border-b border-slate-100 bg-white">
        <div class="max-w-7xl mx-auto px-6 py-12 md:py-16">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-slate-800 tracking-tight leading-tight">
                    Nasze <span class="text-[#E67E22] relative inline-block">
                        sklepy
                        <svg class="absolute -bottom-2 left-0 w-full h-2 text-[#E67E22]/30" viewBox="0 0 200 10" preserveAspectRatio="none">
                            <path d="M0,5 Q25,0 50,5 T100,5 T150,5 T200,5" stroke="currentColor" fill="none" stroke-width="2"/>
                        </svg>
                    </span>
                </h1>
                <p class="text-slate-500 text-lg md:text-xl mt-4 max-w-2xl">
                    Ponad <span class="font-bold text-[#E67E22]" id="storeCount">0</span> sklepów, restauracji i punktów usługowych – wszystko, czego potrzebujesz, znajdziesz w Panoramie.
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12" x-data="storesApp()">
        {{-- Filtry i wyszukiwarka --}}
        <div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-12">
            <div class="flex flex-wrap gap-3">
                <button @click="selectedCategory = 'all'" :class="{'bg-[#E67E22] text-white': selectedCategory === 'all', 'bg-slate-100 text-slate-700 hover:bg-slate-200': selectedCategory !== 'all'}" class="px-6 py-2 rounded-full font-semibold transition-colors duration-200">
                    Wszystkie
                </button>
                <template x-for="category in categories" :key="category">
                    <button @click="selectedCategory = category" :class="{'bg-[#E67E22] text-white': selectedCategory === category, 'bg-slate-100 text-slate-700 hover:bg-slate-200': selectedCategory !== category}" class="px-6 py-2 rounded-full font-semibold transition-colors duration-200" x-text="category"></button>
                </template>
            </div>
            <div class="relative w-full md:w-72">
                <input type="text" x-model="searchQuery" placeholder="Szukaj sklepu..." class="w-full px-4 py-2 border border-slate-200 rounded-full focus:outline-none focus:ring-2 focus:ring-[#E67E22] focus:border-transparent">
                <svg class="absolute right-3 top-2.5 w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
            </div>
        </div>

        {{-- Siatka sklepów --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <template x-for="store in filteredStores" :key="store.id">
                <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 group">
                    <div class="p-6">
                        <div class="flex items-start justify-between mb-4">
                            <div>
                                <h3 class="text-xl font-bold text-slate-800 group-hover:text-[#E67E22] transition-colors" x-text="store.name"></h3>
                                <p class="text-sm text-slate-500 mt-1" x-text="store.category"></p>
                            </div>
                            <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 font-bold">
                                <span x-text="store.name.charAt(0)"></span>
                            </div>
                        </div>
                        <p class="text-slate-600 text-sm mb-4 flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <span x-text="store.location"></span>
                        </p>
                        <div x-show="openStoreId === store.id" x-collapse>
                            <div class="border-t border-slate-100 pt-4 mt-2 space-y-2 text-sm">
                                <p><span class="font-bold">Opis:</span> <span x-text="store.description"></span></p>
                                <p><span class="font-bold">Godziny otwarcia:</span> <span x-text="store.hours"></span></p>
                                <template x-if="store.phone">
                                    <p><span class="font-bold">Telefon:</span> <a :href="'tel:' + store.phone" class="text-[#E67E22] hover:underline" x-text="store.phone"></a></p>
                                </template>
                                <template x-if="store.website">
                                    <p><span class="font-bold">Strona:</span> <a :href="store.website" target="_blank" class="text-[#E67E22] hover:underline" x-text="store.website"></a></p>
                                </template>
                            </div>
                        </div>
                        <button @click="openStoreId = openStoreId === store.id ? null : store.id" class="mt-4 text-[#E67E22] font-semibold text-sm flex items-center gap-1 hover:gap-2 transition-all">
                            <span x-text="openStoreId === store.id ? 'Zwiń szczegóły' : 'Pokaż szczegóły'"></span>
                            <svg class="w-4 h-4" :class="{'rotate-180': openStoreId === store.id}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </button>
                    </div>
                </div>
            </template>
        </div>

        {{-- Komunikat, gdy brak wyników --}}
        <div x-show="filteredStores.length === 0" class="text-center py-16">
            <p class="text-slate-500 text-lg">Nie znaleziono sklepów spełniających kryteria.</p>
        </div>

        {{-- Przycisk do planu galerii --}}
        <div class="text-center mt-16">
            <a href="/plan-centrum" class="group inline-flex items-center justify-center gap-2 bg-[#E67E22] text-white hover:bg-[#D35400] px-8 py-4 rounded-2xl font-bold text-sm uppercase tracking-wider transition-all shadow-md">
                Zobacz plan galerii
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</div>

<script>
    function storesApp() {
        return {
            stores: [
                { id: 1, name: 'ABRA MEBLE', category: 'Meble', location: 'Piętro 2, BOX P215', description: 'Szukasz nowych mebli? Zajrzyj do sklepów meblowych Abry! Szeroki wybór mebli do salonu, sypialni i jadalni.', hours: '10:00-20:00', phone: '660-627-659', website: 'http://www.abra-meble.pl' },
                { id: 2, name: 'GOJA Salon Mody Damskiej', category: 'Moda', location: 'Piętro 1, BOX 129', description: 'Salon mody damskiej GOJA posiada w swojej ofercie konfekcję damską w rozmiarach od 40 do 58. Eleganckie i codzienne stylizacje.', hours: '10:00-21:00', phone: '604 697 485', website: null },
                { id: 3, name: 'MAGAR Salon Jubilerski', category: 'Jubiler', location: 'Piętro 1, BOX 104', description: 'Autoryzowany punkt sprzedaży marek Pandora, Atlantic, Casio. Biżuteria, zegarki i prezenty.', hours: '10:00-21:00', phone: null, website: null },
                { id: 4, name: 'APTEKA CEF@ARM', category: 'Usługi', location: 'Parter, BOX P01', description: 'Twoja apteka w centrum handlowym. Szeroki asortyment leków, suplementów i kosmetyków. Profesjonalna obsługa.', hours: '10:00-21:00', phone: null, website: null },
                { id: 5, name: 'BAG HOUSE', category: 'Akcesoria', location: 'Piętro 1, BOX 105', description: 'Walizki, galanteria skórzana, torby podróżne i biznesowe. Markowe produkty w atrakcyjnych cenach.', hours: '10:00-21:00', phone: null, website: null },
                { id: 6, name: 'BLACK RED WHITE', category: 'Meble', location: 'Piętro 2, BOX 207', description: 'Salon meblowy z szeroką gamą mebli kuchennych, szaf, komód i dekoracji wnętrz.', hours: '10:00-20:00', phone: null, website: null },
                { id: 7, name: 'CARTE D\'OR CAFE', category: 'Gastronomia', location: 'Parter, BOX P04', description: 'Kawiarenka w samym sercu galerii. Idealne miejsce na kawę, ciastko i chwilę relaksu podczas zakupów.', hours: '10:00-21:00', phone: null, website: null },
                { id: 8, name: 'CHATA POLSKA', category: 'Spożywczy', location: 'Parter, BOX P02', description: 'Market spożywczy z szerokim asortymentem produktów regionalnych, świeżego pieczywa, mięs i warzyw.', hours: '10:00-21:00', phone: null, website: null },
                { id: 9, name: 'ESOTIQ', category: 'Moda', location: 'Piętro 1, BOX P11', description: 'Salon bielizny. Bielizna codzienna i kusząca, dla kobiet i mężczyzn. Znane marki i wygodne fasony.', hours: '10:00-21:00', phone: null, website: null },
                { id: 10, name: 'FABRYKA FORMY', category: 'Sport', location: 'Piętro 3, BOX 301', description: 'Klub fitness. Zadbaj o swoją formę w profesjonalnej siłowni z najnowszym sprzętem. Trenerzy personalni.', hours: '08:00-22:00', phone: null, website: null },
                { id: 11, name: 'KUFEREK', category: 'Prezenty', location: 'Piętro 1, BOX 111', description: 'Szkło, dekoracje, prezenty. Unikalne ozdoby do domu i na specjalne okazje.', hours: '10:00-21:00', phone: null, website: null },
                { id: 12, name: 'MANIA SPANIA', category: 'Meble', location: 'Piętro 2, BOX 201', description: 'Materace, łóżka. Bydgoskie Meble – salon meblowy specjalizujący się w zdrowym śnie.', hours: '10:00-20:00', phone: null, website: null },
                { id: 13, name: 'MONNARI', category: 'Moda', location: 'Piętro 1, BOX P12', description: 'Salon mody damskiej. Odzież na co dzień i na wyjątkowe okazje.', hours: '10:00-21:00', phone: null, website: null },
                { id: 14, name: 'MURAZJA', category: 'Spożywczy', location: 'Piętro 1, BOX 106', description: 'Produkty z Azji. Oryginalne przekąski, napoje, kosmetyki i akcesoria.', hours: '10:00-21:00', phone: null, website: null },
                { id: 15, name: 'NO MORE', category: 'Moda', location: 'Piętro 1, BOX 119', description: 'Odzież jeansowa. Modne spodnie, kurtki i akcesoria. Luźny, miejski styl.', hours: '10:00-21:00', phone: null, website: null },
                { id: 16, name: 'Pizzeria OK', category: 'Gastronomia', location: 'Piętro 1, BOX 110', description: 'Pyszna pizza na miejscu lub na wynos. Włoskie przepisy, chrupiące ciasto i świeże składniki.', hours: '11:00-21:00', phone: null, website: null },
                { id: 17, name: 'PRESTIGE', category: 'Moda', location: 'Piętro 1, BOX 102B', description: 'Salon damskiej mody włoskiej. Eleganckie sukienki, garnitury i dodatki.', hours: '10:00-21:00', phone: null, website: null },
                { id: 18, name: 'ROSSMANN', category: 'Usługi', location: 'Parter, BOX P15', description: 'Drogeria. Chemia gospodarcza, kosmetyki, artykuły dla dzieci i zdrowie.', hours: '10:00-21:00', phone: null, website: null },
                { id: 19, name: 'TRAVELPLANET.PL', category: 'Usługi', location: 'Parter, BOX P14', description: 'Biuro podróży. Zaplanuj swoje wymarzone wakacje.', hours: '10:00-18:00', phone: null, website: null }
            ],
            searchQuery: '',
            selectedCategory: 'all',
            openStoreId: null,
            get categories() {
                const cats = new Set(this.stores.map(store => store.category));
                return Array.from(cats).sort();
            },
            get filteredStores() {
                let filtered = this.stores;
                if (this.selectedCategory !== 'all') {
                    filtered = filtered.filter(store => store.category === this.selectedCategory);
                }
                if (this.searchQuery.trim() !== '') {
                    const query = this.searchQuery.toLowerCase();
                    filtered = filtered.filter(store => store.name.toLowerCase().includes(query));
                }
                return filtered;
            }
        }
    }

    // Aktualizacja licznika sklepów
    document.addEventListener('DOMContentLoaded', function() {
        const storeCountElement = document.getElementById('storeCount');
        if (storeCountElement) {
            // Tymczasowo ustawiamy na 19, ale można to zrobić dynamicznie
            storeCountElement.innerText = '19';
        }
    });
</script>
@endsection