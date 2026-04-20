{{-- resources/views/pages/aktualnosci.blade.php --}}
@extends('layouts.app')

@section('title', 'Aktualności - Panorama Gorzów')

@section('content')
<div class="bg-white">
    {{-- Nagłówek (dokładnie jak w sklepach) --}}
    <div class="border-b border-slate-100 bg-white">
        <div class="max-w-7xl mx-auto px-6 py-12 md:py-16">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-black text-slate-800 tracking-tight leading-tight">
                    Nasze <span class="text-[#E67E22] relative inline-block">
                        aktualności
                        <svg class="absolute -bottom-2 left-0 w-full h-2 text-[#E67E22]/30" viewBox="0 0 200 10" preserveAspectRatio="none">
                            <path d="M0,5 Q25,0 50,5 T100,5 T150,5 T200,5" stroke="currentColor" fill="none" stroke-width="2"/>
                        </svg>
                    </span>
                </h1>
                <p class="text-slate-500 text-lg md:text-xl mt-4 max-w-2xl">
                    Bądź na bieżąco – najnowsze wydarzenia i nowości w Panoramie.
                </p>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto px-6 py-12">
        {{-- Filtry i wyszukiwarka (działają przez GET, jak w promocjach) --}}
        <div class="flex flex-col md:flex-row justify-between items-center gap-6 mb-12">
            <div class="flex flex-wrap gap-3">
                <a href="{{ request()->fullUrlWithQuery(['category' => null]) }}" 
                   class="px-6 py-2 rounded-full font-semibold transition-colors duration-200 {{ !request('category') ? 'bg-[#E67E22] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                    Wszystkie
                </a>
                @php
                    $categories = $aktualnosci->pluck('category')->filter()->unique();
                @endphp
                @foreach($categories as $cat)
                    <a href="{{ request()->fullUrlWithQuery(['category' => $cat]) }}" 
                       class="px-6 py-2 rounded-full font-semibold transition-colors duration-200 {{ request('category') == $cat ? 'bg-[#E67E22] text-white' : 'bg-slate-100 text-slate-700 hover:bg-slate-200' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            </div>
            <div class="relative w-full md:w-72">
                <form method="GET" action="{{ url('/aktualnosci') }}">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Szukaj aktualności..." 
                           class="w-full px-4 py-2 border border-slate-200 rounded-full focus:outline-none focus:ring-2 focus:ring-[#E67E22] focus:border-transparent">
                    <button type="submit" class="absolute right-3 top-2.5">
                        <svg class="w-5 h-5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </button>
                </form>
            </div>
        </div>

        {{-- Siatka aktualności (identyczna jak w sklepach, tylko bez rozwijania szczegółów) --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($aktualnosci as $item)
            <div class="bg-white border border-slate-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-lg transition-all duration-300 group">
                {{-- Zdjęcie (z opcjonalnym placeholderem) --}}
                <div class="relative h-52 overflow-hidden bg-slate-100">
                    @if($item->image)
                        <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->title }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <img src="https://placehold.co/600x400/FFEDD5/E67E22?text={{ urlencode($item->title) }}" 
                             alt="{{ $item->title }}" class="w-full h-full object-cover">
                    @endif
                    {{-- Data na zdjęciu (jak w sklepach data ważności) --}}
                    <div class="absolute bottom-3 left-3 bg-black/60 backdrop-blur-sm text-white text-xs px-2 py-1 rounded-full">
                        {{ $item->created_at->format('d.m.Y') }}
                    </div>
                </div>

                <div class="p-6">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="text-xl font-bold text-slate-800 group-hover:text-[#E67E22] transition-colors">
                                {{ $item->title }}
                            </h3>
                            @if($item->category)
                                <p class="text-sm text-slate-500 mt-1">{{ $item->category }}</p>
                            @endif
                        </div>
                        {{-- Ikona/awatar (jak w sklepach) – można dać pierwszą literę tytułu --}}
                        <div class="w-12 h-12 bg-slate-100 rounded-full flex items-center justify-center text-slate-600 font-bold">
                            <span>{{ strtoupper(substr($item->title, 0, 1)) }}</span>
                        </div>
                    </div>

                    {{-- Skrót treści --}}
                    <p class="text-slate-600 text-sm mb-4 leading-relaxed line-clamp-3">
                        {{ Str::limit(strip_tags($item->content ?? ''), 120) }}
                    </p>

                    {{-- Przycisk "Czytaj więcej" (zgodny ze stylem sklepów) --}}
                    <div class="mt-4 pt-4 border-t border-slate-100">
                        <a href="{{ route('aktualnosc.szczegoly', $item->slug ?? $item->id) }}" 
                           class="inline-flex items-center gap-1 text-[#E67E22] font-semibold text-sm hover:gap-2 transition-all">
                            Czytaj więcej
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Paginacja --}}
        <div class="mt-12">
            {{ $aktualnosci->appends(request()->query())->links() }}
        </div>

        {{-- Przycisk do planu galerii (dla spójności) --}}
        <div class="text-center mt-16">
            <a href="/plan-centrum" class="group inline-flex items-center justify-center gap-2 bg-[#E67E22] text-white hover:bg-[#D35400] px-8 py-4 rounded-2xl font-bold text-sm uppercase tracking-wider transition-all shadow-md">
                Zobacz plan galerii
                <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                </svg>
            </a>
        </div>
    </div>
</div>
@endsection