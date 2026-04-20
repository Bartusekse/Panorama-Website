@extends('layouts.app')

@section('title', $aktualnosc->title . ' - Panorama Gorzów')

@section('content')
<div class="bg-white">

    {{-- HERO – jasny, z subtelnym gradientem (spójny z promocjami) --}}
    <div class="border-b border-slate-100 bg-gradient-to-b from-white to-slate-50/50">
        <div class="max-w-7xl mx-auto px-6 py-16 md:py-20">
            <div class="max-w-3xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 text-sm font-semibold text-[#E67E22] mb-4">
                    <span class="w-8 h-[2px] bg-[#E67E22]"></span>
                    Aktualność
                </div>
                <h1 class="text-3xl md:text-5xl lg:text-6xl font-black text-slate-800 tracking-tight leading-tight">
                    {{ $aktualnosc->title }}
                </h1>
                <div class="flex items-center justify-center gap-2 mt-6 text-slate-500 text-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>{{ $aktualnosc->created_at->translatedFormat('j F Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- TREŚĆ --}}
    <div class="max-w-3xl mx-auto px-6 py-16 md:py-20">
        {{-- Link powrotu --}}
        <div class="mb-8">
            <a href="{{ route('aktualnosci') }}" class="inline-flex items-center gap-2 text-slate-500 hover:text-[#E67E22] text-sm font-semibold transition-all group">
                <svg class="w-4 h-4 group-hover:-translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                ← Wszystkie aktualności
            </a>
        </div>

        {{-- ZDJĘCIE --}}
        @if($aktualnosc->image)
            <div class="rounded-2xl overflow-hidden shadow-md border border-slate-100 mb-10">
                <img src="{{ asset('storage/' . $aktualnosc->image) }}" alt="{{ $aktualnosc->title }}" class="w-full h-auto object-cover">
            </div>
        @endif

        {{-- TREŚĆ --}}
        <div class="prose prose-lg prose-slate max-w-none">
            {!! $aktualnosc->content ?? '<p class="text-slate-400 text-center py-8">Brak treści tej aktualności.</p>' !!}
        </div>

        {{-- UDOSTĘPNIANIE --}}
        <div class="mt-16 pt-8 border-t border-slate-100 text-center">
            <p class="text-slate-400 text-sm mb-4">Podziel się tą aktualnością</p>
            <div class="flex justify-center gap-3">
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="w-10 h-10 bg-slate-50 hover:bg-[#E67E22] hover:text-white text-slate-500 rounded-full flex items-center justify-center transition-all">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.879v-6.99h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.99C18.343 21.128 22 16.991 22 12z"/></svg>
                </a>
                <a href="https://twitter.com/intent/tweet?text={{ urlencode($aktualnosc->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" class="w-10 h-10 bg-slate-50 hover:bg-[#E67E22] hover:text-white text-slate-500 rounded-full flex items-center justify-center transition-all">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                </a>
            </div>
        </div>

        {{-- PRZYCISK POWROTU NA DOLE --}}
        <div class="text-center mt-12">
            <a href="{{ route('aktualnosci') }}" class="inline-flex items-center gap-2 bg-white border border-slate-200 hover:border-[#E67E22] hover:text-[#E67E22] text-slate-700 font-bold py-3 px-8 rounded-full transition-all shadow-sm">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Wróć do listy aktualności
            </a>
        </div>
    </div>

</div>
@endsection