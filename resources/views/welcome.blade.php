@extends('layouts.app')

@section('content')
<div class="bg-white">

    {{-- SLIDER BANEROWY – nowoczesny, z efektem glassmorphism i płynną animacją --}}
    <section class="relative">
        <div x-data="{
            slides: [
                { id: 1, image: 'https://placehold.co/1920x600/FFE4D6/E67E22?text=Letnia+Wyprzedaż', title: 'Letnia Wyprzedaż', description: 'Rabaty nawet do -70% w wybranych sklepach!', btnText: 'Sprawdź promocje', btnLink: '/promocje' },
                { id: 2, image: 'https://placehold.co/1920x600/FFF1E6/E67E22?text=Nowa+Strefa+Mody', title: 'Nowa Strefa Mody', description: 'Poznaj najnowsze kolekcje w Panoramie.', btnText: 'Zobacz sklepy', btnLink: '/sklepy' },
                { id: 3, image: 'https://placehold.co/1920x600/FEEDD5/E67E22?text=Dzień+Rodziny', title: 'Dzień Rodziny', description: 'Atrakcje i konkursy dla całej rodziny.', btnText: 'Więcej informacji', btnLink: '/wydarzenia' }
            ],
            currentSlide: 1,
            autoplayInterval: null,
            startAutoplay() {
                this.autoplayInterval = setInterval(() => { this.next(); }, 5000);
            },
            stopAutoplay() { clearInterval(this.autoplayInterval); },
            next() { this.currentSlide = this.currentSlide < this.slides.length ? this.currentSlide + 1 : 1; },
            prev() { this.currentSlide = this.currentSlide > 1 ? this.currentSlide - 1 : this.slides.length; }
        }"
        x-init="startAutoplay()"
        @mouseenter="stopAutoplay()"
        @mouseleave="startAutoplay()"
        class="relative h-[550px] md:h-[650px] overflow-hidden">

            <template x-for="(slide, index) in slides" :key="slide.id">
                <div x-show="currentSlide === index + 1"
                     x-transition:enter="transition ease-out duration-700"
                     x-transition:enter-start="opacity-0 scale-105"
                     x-transition:enter-end="opacity-100 scale-100"
                     x-transition:leave="transition ease-in duration-500"
                     x-transition:leave-start="opacity-100 scale-100"
                     x-transition:leave-end="opacity-0 scale-105"
                     class="absolute inset-0 w-full h-full">
                    <img :src="slide.image" alt="Baner" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-black/30 to-transparent"></div>
                    <div class="absolute inset-0 flex items-center justify-center text-center text-white">
                        <div class="px-6 max-w-3xl">
                            <div class="inline-block bg-white/20 backdrop-blur-md rounded-full px-4 py-1 text-sm font-semibold mb-4">
                                Promocja
                            </div>
                            <h2 x-text="slide.title" class="text-4xl md:text-6xl lg:text-7xl font-black mb-4 tracking-tight leading-tight"></h2>
                            <p x-text="slide.description" class="text-lg md:text-xl text-white/90 mb-8 max-w-xl mx-auto"></p>
                            <a :href="slide.btnLink" class="inline-flex items-center gap-2 bg-[#E67E22] hover:bg-[#D35400] text-white font-bold py-3 px-8 rounded-full transition-all shadow-lg hover:shadow-xl">
                                <span x-text="slide.btnText"></span>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </template>

            <button @click="prev()" class="absolute left-6 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/40 text-white p-2 rounded-full backdrop-blur-sm transition-all z-10">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </button>
            <button @click="next()" class="absolute right-6 top-1/2 -translate-y-1/2 bg-white/20 hover:bg-white/40 text-white p-2 rounded-full backdrop-blur-sm transition-all z-10">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
            </button>

            <div class="absolute bottom-6 left-1/2 -translate-x-1/2 flex gap-2 z-10">
                <template x-for="(slide, index) in slides" :key="slide.id">
                    <button @click="currentSlide = index + 1" class="h-2 rounded-full transition-all duration-300" :class="currentSlide === index + 1 ? 'w-8 bg-[#E67E22]' : 'w-2 bg-white/60'"></button>
                </template>
            </div>
        </div>
    </section>

    {{-- KARUZELA Z NAJPOPULARNIEJSZYMI SKLEPAMI – bardziej nowoczesna, z efektem przesunięcia --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <h2 class="text-3xl md:text-4xl font-black text-slate-800">
                    Najpopularniejsze 
                    <span class="text-[#E67E22] relative inline-block">
                        sklepy
                        <svg class="absolute -bottom-2 left-0 w-full h-2 text-[#E67E22]/30" viewBox="0 0 200 8" preserveAspectRatio="none">
                            <path d="M0,4 Q25,0 50,4 T100,4 T150,4 T200,4" stroke="currentColor" fill="none" stroke-width="2"/>
                        </svg>
                    </span>
                </h2>
                <p class="text-slate-500 mt-2">Ulubione marki naszych klientów</p>
            </div>

            <div x-data="{
                stores: [
                    { id: 1, name: 'ABRA MEBLE', logo: 'https://placehold.co/200x100/FFEDD5/E67E22?text=ABRA', link: '/sklepy/abra-meble' },
                    { id: 2, name: 'GOJA', logo: 'https://placehold.co/200x100/FFEDD5/E67E22?text=GOJA', link: '/sklepy/goja' },
                    { id: 3, name: 'MAGAR', logo: 'https://placehold.co/200x100/FFEDD5/E67E22?text=MAGAR', link: '/sklepy/magar' },
                    { id: 4, name: 'ROSSMANN', logo: 'https://placehold.co/200x100/FFEDD5/E67E22?text=ROSSMANN', link: '/sklepy/rossmann' },
                    { id: 5, name: 'CINEMA CITY', logo: 'https://placehold.co/200x100/FFEDD5/E67E22?text=Cinema+City', link: '/rozrywka' },
                    { id: 6, name: 'FABRYKA FORMY', logo: 'https://placehold.co/200x100/FFEDD5/E67E22?text=Fabryka+Formy', link: '/uslugi' }
                ],
                currentIndex: 0,
                visibleCount: 4,
                init() {
                    this.calculateVisibleCount();
                    window.addEventListener('resize', () => this.calculateVisibleCount());
                },
                calculateVisibleCount() {
                    if (window.innerWidth >= 1024) this.visibleCount = 4;
                    else if (window.innerWidth >= 768) this.visibleCount = 3;
                    else this.visibleCount = 2;
                },
                next() { if (this.currentIndex + this.visibleCount < this.stores.length) this.currentIndex++; },
                prev() { if (this.currentIndex > 0) this.currentIndex--; },
                get visibleStores() { return this.stores.slice(this.currentIndex, this.currentIndex + this.visibleCount); }
            }" x-init="init()" class="relative">
                <button @click="prev()" :disabled="currentIndex === 0" class="absolute left-0 top-1/2 -translate-y-1/2 -ml-5 z-10 bg-white rounded-full p-3 shadow-md hover:shadow-lg transition-all disabled:opacity-30">
                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </button>
                <div class="overflow-hidden">
                    <div class="flex transition-transform duration-500 ease-out" :style="'transform: translateX(-' + (currentIndex * (100 / visibleCount)) + '%)'">
                        <template x-for="store in stores" :key="store.id">
                            <div class="w-1/2 md:w-1/3 lg:w-1/4 flex-shrink-0 p-4">
                                <a :href="store.link" class="group block bg-slate-50 rounded-2xl p-6 text-center hover:bg-white hover:shadow-lg transition-all duration-300 border border-transparent hover:border-slate-100">
                                    <img :src="store.logo" :alt="store.name" class="h-16 mx-auto mb-4 object-contain transition-transform group-hover:scale-105">
                                    <h3 class="font-bold text-slate-700 group-hover:text-[#E67E22] transition-colors" x-text="store.name"></h3>
                                </a>
                            </div>
                        </template>
                    </div>
                </div>
                <button @click="next()" :disabled="currentIndex + visibleCount >= stores.length" class="absolute right-0 top-1/2 -translate-y-1/2 -mr-5 z-10 bg-white rounded-full p-3 shadow-md hover:shadow-lg transition-all disabled:opacity-30">
                    <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </button>
            </div>
            <div class="text-center mt-10">
                <a href="/sklepy" class="inline-flex items-center gap-2 text-[#E67E22] font-bold hover:gap-3 transition-all">
                    Zobacz wszystkie sklepy
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- SEKCJA PROMOCJI – z lekkim tłem i dużymi kartami --}}
    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <h2 class="text-3xl md:text-4xl font-black text-slate-800">
                    <span class="relative inline-block">
                        Promocje
                        <svg class="absolute -bottom-2 left-0 w-full h-2 text-[#E67E22]/30" viewBox="0 0 200 8" preserveAspectRatio="none">
                            <path d="M0,4 Q25,0 50,4 T100,4 T150,4 T200,4" stroke="currentColor" fill="none" stroke-width="2"/>
                        </svg>
                    </span>
                </h2>
                <p class="text-slate-500 mt-2">Nie przegap wyjątkowych okazji</p>
            </div>

            @if(isset($promotions) && $promotions->count())
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($promotions as $promotion)
                    <div class="group bg-white rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 hover:-translate-y-2">
                        <div class="relative h-56 overflow-hidden">
                            @if($promotion->image)
                                <img src="{{ asset('storage/' . $promotion->image) }}" alt="{{ $promotion->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @else
                                <img src="https://placehold.co/600x400/FFEDD5/E67E22?text={{ urlencode($promotion->title) }}" alt="{{ $promotion->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @endif
                            @if($promotion->discount)
                                <div class="absolute top-4 left-4 bg-red-500 text-white text-xs font-bold px-3 py-1.5 rounded-full shadow-lg">{{ $promotion->discount }}</div>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-slate-800 mb-2 group-hover:text-[#E67E22] transition-colors">{{ $promotion->title }}</h3>
                            <p class="text-slate-500 mb-4 line-clamp-2">{{ Str::limit($promotion->description ?? 'Brak opisu', 90) }}</p>
                            @if($promotion->valid_until)
                                <p class="text-xs text-slate-400 mb-3">Ważna do: {{ $promotion->valid_until->format('d.m.Y') }}</p>
                            @endif
                            <a href="/promocje/{{ $promotion->slug ?? $promotion->id }}" class="inline-flex items-center gap-1 text-[#E67E22] font-semibold text-sm hover:gap-2 transition-all">
                                Szczegóły
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-slate-500">Wkrótce pojawią się nowe promocje!</p>
                </div>
            @endif

            <div class="text-center mt-12">
                <a href="/promocje" class="inline-flex items-center gap-2 bg-[#E67E22] hover:bg-[#D35400] text-white font-bold py-3 px-8 rounded-full transition-all shadow-md hover:shadow-lg">
                    Wszystkie promocje
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>
        </div>
    </section>

    {{-- SEKCJA AKTUALNOŚCI – czystsza, z datą jako badge --}}
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center mb-14">
                <h2 class="text-3xl md:text-4xl font-black text-slate-800">
                    <span class="relative inline-block">
                        Aktualności
                        <svg class="absolute -bottom-2 left-0 w-full h-2 text-[#E67E22]/30" viewBox="0 0 200 8" preserveAspectRatio="none">
                            <path d="M0,4 Q25,0 50,4 T100,4 T150,4 T200,4" stroke="currentColor" fill="none" stroke-width="2"/>
                        </svg>
                    </span>
                </h2>
                <p class="text-slate-500 mt-2">Bądź na bieżąco z wydarzeniami</p>
            </div>

            @if(isset($aktualnosci) && $aktualnosci->count())
                <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($aktualnosci as $aktualnosc)
                    <div class="group bg-white border border-slate-100 rounded-2xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-500 hover:-translate-y-1">
                        <div class="relative h-52 overflow-hidden">
                            @if($aktualnosc->image)
                                <img src="{{ asset('storage/' . $aktualnosc->image) }}" alt="{{ $aktualnosc->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @else
                                <img src="https://placehold.co/600x400/FFEDD5/E67E22?text={{ urlencode($aktualnosc->title) }}" alt="{{ $aktualnosc->title }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700">
                            @endif
                            <div class="absolute bottom-3 left-3 bg-white/90 backdrop-blur-sm text-slate-800 text-xs font-bold px-2.5 py-1 rounded-full shadow-sm">
                                {{ $aktualnosc->created_at->format('d.m.Y') }}
                            </div>
                        </div>
                        <div class="p-6">
                            <h3 class="text-xl font-bold text-slate-800 mb-2 group-hover:text-[#E67E22] transition-colors line-clamp-2">{{ $aktualnosc->title }}</h3>
                            <p class="text-slate-500 mb-4 line-clamp-3">{{ Str::limit(strip_tags($aktualnosc->content ?? ''), 100) }}</p>
                            <a href="{{ route('aktualnosc.szczegoly', $aktualnosc->slug ?? $aktualnosc->id) }}" class="inline-flex items-center gap-1 text-[#E67E22] font-semibold text-sm hover:gap-2 transition-all">
                                Czytaj więcej
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                            </a>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-12">
                    <p class="text-slate-500">Wkrótce pojawią się nowe aktualności!</p>
                </div>
            @endif

            <div class="text-center mt-12">
                <a href="/aktualnosci" class="inline-flex items-center gap-2 text-[#E67E22] font-bold hover:gap-3 transition-all">
                    Wszystkie aktualności
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>
    </section>

</div>
@endsection