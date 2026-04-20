@extends('layouts.app')

@section('content')
<div class="flex flex-col lg:flex-row w-full min-h-screen lg:min-h-0 lg:h-[calc(100vh-80px)] bg-[#f5f7f9] overflow-y-auto lg:overflow-hidden">
    <!-- LEWY PANEL (Kategorie i Sklepy) -->
    <div class="w-full lg:w-72 bg-[#f5f7f9] border-b lg:border-b-0 lg:border-r border-gray-200 flex flex-col flex-shrink-0 z-20 order-2 lg:order-1 lg:h-full">
        <!-- Kategorie -->
        <div class="p-6 pb-2 border-b border-gray-200/60">
            <h3 class="text-lg font-medium text-gray-800 mb-4">Wybierz kategorię</h3>
            <ul class="space-y-2.5 text-sm text-gray-600" id="category-list">
                <li class="cursor-pointer hover:text-indigo-600 transition-colors flex items-center justify-between" data-category="">
                    <span class="font-bold text-indigo-600">Wszystkie kategorie</span>
                    <div class="w-2.5 h-2.5 rounded-full bg-red-500"></div>
                </li>
                <li class="cursor-pointer hover:text-indigo-600 transition-colors" data-category="Akcesoria i dodatki">Akcesoria i dodatki</li>
                <li class="cursor-pointer hover:text-indigo-600 transition-colors" data-category="Artykuły dziecięce">Artykuły dziecięce</li>
                <li class="cursor-pointer hover:text-indigo-600 transition-colors" data-category="Dom i multimedia">Dom i multimedia</li>
                <li class="cursor-pointer hover:text-indigo-600 transition-colors" data-category="Gastronomia">Gastronomia</li>
                <li class="cursor-pointer hover:text-indigo-600 transition-colors" data-category="Moda">Moda</li>
                <li class="cursor-pointer hover:text-indigo-600 transition-colors" data-category="Obuwie i galanteria skórzana">Obuwie i galanteria skórzana</li>
                <li class="cursor-pointer hover:text-indigo-600 transition-colors" data-category="Sport i rekreacja">Sport i rekreacja</li>
                <li class="cursor-pointer hover:text-indigo-600 transition-colors" data-category="Supermarket">Supermarket</li>
                <li class="cursor-pointer hover:text-indigo-600 transition-colors" data-category="Usługi i inne">Usługi i inne</li>
            </ul>
        </div>
        
        <!-- Wyszukiwarka -->
        <div class="p-4 pt-6">
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <svg class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </div>
                <input type="text" id="search-input" class="block w-full pl-9 pr-3 py-2 border border-gray-300 rounded-full text-sm placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-indigo-500 focus:border-indigo-500 bg-white" placeholder="WPISZ NAZWĘ SKLEPU">
            </div>
        </div>

        <!-- Lista Sklepów -->
        <div class="flex-1 overflow-y-auto p-4 pt-0">
            <ul class="space-y-3 text-sm text-gray-700" id="store-list-sidebar">
                <!-- Generowane przez JS -->
            </ul>
        </div>
    </div>

    <!-- ŚRODEK (Mapa 3D) -->
    <div class="relative flex-grow h-[60vh] min-h-[400px] lg:h-full bg-[#f1f5f9] overflow-hidden flex flex-col order-1 lg:order-2 border-b lg:border-b-0 border-gray-200">
        
        <!-- Paski opcji na górze mapy -->
        <div class="absolute top-2 sm:top-6 left-0 right-0 flex flex-col sm:flex-row justify-center sm:justify-between items-center px-2 sm:px-8 gap-2 z-30 pointer-events-none">
            <!-- Wybór poziomu -->
            <div class="pointer-events-auto bg-white/95 backdrop-blur-sm rounded-full shadow-sm border border-gray-200 px-1 py-1 flex items-center text-[10px] sm:text-xs font-bold text-gray-700 max-w-[95vw] overflow-x-auto">
                <span class="px-2 sm:px-3 hidden sm:inline">WYBIERZ POZIOM:</span>
                <div class="flex" id="floor-selector">
                    <button class="floor-btn px-3 sm:px-4 py-1.5 rounded-full transition-colors active bg-[#22c55e] text-white whitespace-nowrap" data-floor="0">POZIOM 0</button>
                    <button class="floor-btn px-3 sm:px-4 py-1.5 rounded-full transition-colors hover:bg-gray-100 whitespace-nowrap" data-floor="1">POZIOM 1</button>
                    <button class="floor-btn px-3 sm:px-4 py-1.5 rounded-full transition-colors hover:bg-gray-100 whitespace-nowrap" data-floor="2">POZIOM 2</button>
                    <button class="floor-btn px-3 sm:px-4 py-1.5 rounded-full transition-colors hover:bg-gray-100 whitespace-nowrap" data-floor="3">POZIOM 3</button>
                </div>
            </div>
            
            <!-- Ikony pomocnicze -->
            <div class="pointer-events-auto bg-white/95 backdrop-blur-sm rounded-full shadow-sm border border-gray-200 px-2 py-1 flex items-center text-[10px] sm:text-xs font-bold text-gray-700 hidden sm:flex">
                <span class="px-3">IKONY POMOCNICZE:</span>
                <div class="flex" id="aux-toggle">
                    <button class="aux-btn px-4 py-1.5 rounded-full transition-colors hover:bg-gray-100" data-val="tak">TAK</button>
                    <button class="aux-btn px-4 py-1.5 rounded-full transition-colors bg-[#22c55e] text-white" data-val="nie">NIE</button>
                </div>
            </div>
        </div>

        <!-- Three.js Canvas Container -->
        <div id="three-container" class="absolute inset-0 w-full h-full cursor-grab active:cursor-grabbing"></div>

        <!-- Hover Tooltip -->
        <div id="hover-tooltip" class="absolute hidden bg-white text-gray-900 border border-gray-200 text-sm font-bold px-3 py-1.5 rounded-lg shadow-xl z-30 pointer-events-none transform -translate-x-1/2 -translate-y-full mb-3 whitespace-nowrap transition-opacity duration-150"></div>

        <!-- Zoom Controls -->
        <div class="absolute bottom-6 right-6 flex flex-col gap-3 z-30 pointer-events-auto">
            <button id="zoom-in" class="w-10 h-10 rounded-full bg-[#ef4444] text-white shadow-lg flex items-center justify-center hover:bg-red-600 transition-colors focus:outline-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"></path></svg>
            </button>
            <button id="zoom-out" class="w-10 h-10 rounded-full bg-[#ef4444] text-white shadow-lg flex items-center justify-center hover:bg-red-600 transition-colors focus:outline-none">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M20 12H4"></path></svg>
            </button>
        </div>

        <!-- Loading State -->
        <div id="loading-overlay" class="absolute inset-0 flex flex-col items-center justify-center bg-white/90 z-50 transition-opacity duration-700">
            <div class="relative w-16 h-16 mb-4">
                <div class="absolute inset-0 border-4 border-[#22c55e]/20 border-t-[#22c55e] rounded-full animate-spin"></div>
            </div>
            <h2 class="text-xl font-bold text-gray-800">Wczytywanie planu 3D...</h2>
        </div>
        
        <!-- Store Info Card (Hidden by default) -->
        <div id="store-info-card" class="absolute bottom-2 sm:bottom-auto sm:top-20 left-2 right-2 sm:left-auto sm:right-6 w-auto sm:w-80 bg-white/95 backdrop-blur-md p-5 sm:p-6 rounded-2xl shadow-2xl border border-gray-100 transform transition-all duration-400 ease-out opacity-0 translate-y-[-20px] scale-95 pointer-events-none z-50">
            <button id="close-info" class="absolute top-4 right-4 text-gray-400 hover:text-gray-900 bg-gray-50 hover:bg-gray-100 rounded-full p-1.5 transition-colors focus:outline-none pointer-events-auto">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </button>
            <div class="flex items-center gap-2 mb-3">
                <span id="store-color-badge" class="w-3.5 h-3.5 rounded-full bg-gray-400 shadow-sm"></span>
                <span id="store-category" class="text-xs font-bold text-gray-500 uppercase tracking-widest">Kategoria</span>
            </div>
            <h3 id="store-name" class="text-2xl font-black text-gray-900 mb-2 leading-tight">Nazwa Sklepu</h3>
            <p id="store-description" class="text-sm text-gray-600 leading-relaxed">Opis sklepu pojawi się tutaj.</p>
        </div>
    </div>

    <!-- PRAWY PANEL (Legenda) -->
    <div class="w-full lg:w-72 bg-[#f5f7f9] border-l border-gray-200 flex-shrink-0 lg:h-full overflow-y-auto p-6 z-20 order-3">
        <h3 class="text-lg font-medium text-gray-800 mb-6">Legenda</h3>
        <ul class="space-y-4 text-sm text-gray-600" id="legend-list">
            <li class="flex items-center gap-3 cursor-pointer hover:text-indigo-600 transition-colors"><div class="w-6 h-6 flex items-center justify-center border border-red-500 text-red-500 rounded text-xs font-bold">P</div> Darmowy parking</li>
            <li class="flex items-center gap-3 cursor-pointer hover:text-indigo-600 transition-colors"><div class="w-6 h-6 flex items-center justify-center border border-red-500 text-red-500 rounded text-xs font-bold"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg></div> Stacja naprawy rowerów</li>
            <li class="flex items-center gap-3 cursor-pointer hover:text-indigo-600 transition-colors"><div class="w-6 h-6 flex items-center justify-center border border-red-500 text-red-500 rounded text-xs font-bold"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg></div> Pokój maluszka</li>
            <li class="flex items-center gap-3 cursor-pointer hover:text-indigo-600 transition-colors"><div class="w-6 h-6 flex items-center justify-center border border-red-500 text-red-500 rounded text-xs font-bold">ATM</div> Bankomat</li>
            <li class="flex items-center gap-3 cursor-pointer hover:text-indigo-600 transition-colors"><div class="w-6 h-6 flex items-center justify-center border border-red-500 text-red-500 rounded text-xs font-bold">TAXI</div> Taxi</li>
            <li class="flex items-center gap-3 cursor-pointer hover:text-indigo-600 transition-colors"><div class="w-6 h-6 flex items-center justify-center border border-red-500 text-red-500 rounded text-xs font-bold">WC</div> Toalety</li>
            <li class="flex items-center gap-3 cursor-pointer hover:text-indigo-600 transition-colors"><div class="w-6 h-6 flex items-center justify-center border border-red-500 text-red-500 rounded text-xs font-bold"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg></div> Wejście</li>
        </ul>
    </div>
</div>
@endsection

@push('scripts')
<!-- Import maps for Three.js -->
<script type="importmap">
  {
    "imports": {
      "three": "https://unpkg.com/three@0.160.0/build/three.module.js",
      "three/addons/": "https://unpkg.com/three@0.160.0/examples/jsm/"
    }
  }
</script>

<script type="module">
    import * as THREE from 'three';
    import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

    // Definicja danych lokali z podziałem na piętra
    const floorsData = {
        "0": [
            // Główny duży lokal (02) - lewy dół
            { id: '02', name: "Lokal 02", category: "Moda", color: "#E67E22", posX: -7, posZ: 4, width: 11, depth: 7, height: 2.5, rotY: -0.15, desc: "Największy lokal, główny najemca (anchor store)." },
            { id: 'B', name: "Lokal B", category: "Usługi", color: "#3B82F6", posX: -0.5, posZ: 7.5, width: 2, depth: 2, height: 2, rotY: -0.2, desc: "Punkt usługowy przy wejściu." },
            { id: 'A', name: "Lokal A", category: "Usługi", color: "#3B82F6", posX: 1.5, posZ: 7.8, width: 2, depth: 2, height: 2, rotY: -0.2, desc: "Punkt usługowy przy wejściu." },
            { id: '01', name: "Lokal 01", category: "Moda", color: "#E67E22", posX: 4.5, posZ: 8.3, width: 4, depth: 2.5, height: 2, rotY: -0.2, desc: "Lokal handlowy przy wejściu południowym." },
            
            // Prawe skrzydło
            { id: 'p14', name: "Lokal p14", category: "Inne", color: "#9CA3AF", posX: 7.5, posZ: 7.5, width: 2, depth: 2, height: 2, rotY: 0.5, desc: "Lokal narożny." },
            { id: 'p13', name: "Lokal p13", category: "Inne", color: "#9CA3AF", posX: 8.5, posZ: 6, width: 2, depth: 2, height: 2, rotY: 0.5, desc: "Lokal handlowy." },
            { id: 'p12', name: "Lokal p12", category: "Moda", color: "#E67E22", posX: 10, posZ: 3.5, width: 3, depth: 4, height: 2, rotY: 0.5, desc: "Sklep odzieżowy." },
            { id: 'p11', name: "Lokal p11", category: "Sport", color: "#EF4444", posX: 11.5, posZ: 1, width: 3, depth: 3, height: 2, rotY: 0.5, desc: "Sklep ze sprzętem sportowym." },
            { id: 'p10', name: "Lokal p10", category: "Sport", color: "#EF4444", posX: 12.8, posZ: -1.2, width: 3, depth: 3, height: 2, rotY: 0.5, desc: "Sklep sportowy." },
            { id: 'p9', name: "Lokal p9", category: "Moda", color: "#E67E22", posX: 14.5, posZ: -4, width: 4, depth: 4, height: 2, rotY: 0.5, desc: "Duży sklep z modą." },
            { id: 'p8', name: "Lokal p8", category: "Gastronomia", color: "#10B981", posX: 11.5, posZ: -5.5, width: 4.5, depth: 4, height: 2, rotY: 0.5, desc: "Restauracja / strefa gastro." },
            
            // Górne skrzydło
            { id: 'p7', name: "Lokal p7", category: "Moda", color: "#E67E22", posX: 7, posZ: -5.5, width: 3, depth: 3, height: 2, rotY: -0.1, desc: "Sklep odzieżowy." },
            { id: 'p6', name: "Lokal p6", category: "Usługi", color: "#3B82F6", posX: 4.5, posZ: -5.2, width: 2, depth: 3, height: 2, rotY: -0.1, desc: "Punkt usługowy." },
            { id: 'p5', name: "Lokal p5", category: "Inne", color: "#9CA3AF", posX: 1, posZ: -4.8, width: 5, depth: 3.5, height: 2, rotY: -0.1, desc: "Średni lokal handlowy." },
            { id: 'WC', name: "Toalety", category: "Inne", color: "#6B7280", posX: -2.5, posZ: -4.5, width: 2, depth: 2, height: 2, rotY: -0.1, desc: "Toalety ogólnodostępne." },
            { id: 'p3', name: "Lokal p3", category: "Usługi", color: "#3B82F6", posX: -3.5, posZ: -2.5, width: 2.5, depth: 2, height: 2, rotY: -0.1, desc: "Punkt usługowy." },
            { id: 'p4', name: "Lokal p4", category: "Usługi", color: "#3B82F6", posX: -1.5, posZ: -2.3, width: 2, depth: 2, height: 2, rotY: -0.1, desc: "Punkt usługowy." },
            
            // Skrajny lewy
            { id: 'p17', name: "Lokal p17", category: "Inne", color: "#9CA3AF", posX: -6.5, posZ: -3.5, width: 3, depth: 2, height: 2, rotY: -0.3, desc: "Lokal przy wejściu zachodnim." },

            // Wyspa na środku
            { id: 'p15', name: "Lokal p15", category: "Moda", color: "#E67E22", posX: 7.5, posZ: 0.5, width: 2.5, depth: 7, height: 1.5, rotY: 0.5, desc: "Centralna wyspa sklepowa." },
            { id: 'p16', name: "Lokal p16", category: "Gastronomia", color: "#10B981", posX: 5.5, posZ: -2, width: 2, depth: 2, height: 1.5, rotY: 0.5, desc: "Kawiarnia na wyspie." }
        ],
        "1": [
            // 1 Piętro
            { id: '106', name: "Lokal 106", category: "Moda", color: "#E67E22", posX: -7, posZ: 4, width: 11, depth: 7, height: 2.5, rotY: -0.15 },
            
            // Dolne lokale
            { id: '105a', name: "Lokal 105", category: "Gastronomia", color: "#10B981", posX: -2.5, posZ: 7.2, width: 2.5, depth: 2, height: 2, rotY: -0.2 },
            { id: '105b', name: "Lokal 105", category: "Gastronomia", color: "#10B981", posX: -0.5, posZ: 7.5, width: 2.5, depth: 2, height: 2, rotY: -0.2 },
            { id: '104', name: "Lokal 104", category: "Usługi", color: "#3B82F6", posX: 1.5, posZ: 7.8, width: 2, depth: 2, height: 2, rotY: -0.2 },
            { id: '103a', name: "Lokal 103", category: "Usługi", color: "#3B82F6", posX: 4, posZ: 8.2, width: 3, depth: 2, height: 2, rotY: -0.2 },
            
            // Prawe skrzydło
            { id: '101', name: "Lokal 101", category: "Moda", color: "#E67E22", posX: 7, posZ: 8.5, width: 3.5, depth: 3, height: 2, rotY: 0.5 },
            { id: '119', name: "Lokal 119", category: "Usługi", color: "#3B82F6", posX: 8.5, posZ: 6.5, width: 2.5, depth: 2.5, height: 2, rotY: 0.5 },
            { id: '118', name: "Lokal 118", category: "Inne", color: "#9CA3AF", posX: 9.5, posZ: 5, width: 2.5, depth: 2.5, height: 2, rotY: 0.5 },
            { id: '117', name: "Lokal 117", category: "Sport", color: "#EF4444", posX: 10.5, posZ: 3.5, width: 3, depth: 2.5, height: 2, rotY: 0.5 },
            { id: '116', name: "Lokal 116", category: "Sport", color: "#EF4444", posX: 11.5, posZ: 1.5, width: 3, depth: 3, height: 2, rotY: 0.5 },
            { id: '115', name: "Lokal 115", category: "Moda", color: "#E67E22", posX: 13.5, posZ: -1.5, width: 4, depth: 4, height: 2, rotY: 0.5 },
            { id: '114', name: "Lokal 114", category: "Moda", color: "#E67E22", posX: 11, posZ: -4, width: 3, depth: 4, height: 2, rotY: 0.5 },
            
            // Górne skrzydło
            { id: '113', name: "Lokal 113", category: "Inne", color: "#9CA3AF", posX: 9, posZ: -6, width: 2, depth: 3, height: 2, rotY: 0.5 },
            { id: '112', name: "Lokal 112", category: "Inne", color: "#9CA3AF", posX: 7, posZ: -5.5, width: 2.5, depth: 3, height: 2, rotY: -0.1 },
            { id: '111', name: "Lokal 111", category: "Moda", color: "#E67E22", posX: 4.5, posZ: -5, width: 3, depth: 3, height: 2, rotY: -0.1 },
            { id: '110', name: "Lokal 110", category: "Moda", color: "#E67E22", posX: 2, posZ: -4.5, width: 3, depth: 3, height: 2, rotY: -0.1 },
            { id: '109', name: "Lokal 109", category: "Usługi", color: "#3B82F6", posX: 0, posZ: -4, width: 2, depth: 2, height: 2, rotY: -0.1 },
            { id: '108', name: "Lokal 108", category: "Usługi", color: "#3B82F6", posX: -1.5, posZ: -3.8, width: 2, depth: 2, height: 2, rotY: -0.1 },
            { id: 'WC_1', name: "Toalety", category: "Inne", color: "#6B7280", posX: -3.5, posZ: -3.5, width: 2, depth: 2, height: 2, rotY: -0.1 },
            { id: '107', name: "Lokal 107", category: "Inne", color: "#9CA3AF", posX: -6.5, posZ: -3.5, width: 3, depth: 2, height: 2, rotY: -0.3 },

            // Wyspa
            { id: '123', name: "Lokal 123", category: "Inne", color: "#9CA3AF", posX: 8.6, posZ: 1.5, width: 2, depth: 2, height: 1.5, rotY: 0.5 },
            { id: '122', name: "Lokal 122", category: "Usługi", color: "#3B82F6", posX: 7.4, posZ: 0.5, width: 2, depth: 2, height: 1.5, rotY: 0.5 },
            { id: '121', name: "Lokal 121", category: "Moda", color: "#E67E22", posX: 6.2, posZ: -0.5, width: 2, depth: 2, height: 1.5, rotY: 0.5 },
            { id: '120', name: "Lokal 120", category: "Gastronomia", color: "#10B981", posX: 5, posZ: -1.5, width: 2, depth: 2, height: 1.5, rotY: 0.5 }
        ],
        "2": [
            // 2 Piętro
            { id: '207', name: "Lokal 207", category: "Moda", color: "#E67E22", posX: -7, posZ: 4, width: 11, depth: 7, height: 2.5, rotY: -0.15 },
            { id: '206', name: "Lokal 206", category: "Usługi", color: "#3B82F6", posX: 1, posZ: 8, width: 6, depth: 2.5, height: 2, rotY: -0.2 },
            
            { id: '205', name: "Lokal 205", category: "Inne", color: "#9CA3AF", posX: 6, posZ: 8.5, width: 3, depth: 3, height: 2, rotY: 0.5 },
            { id: '204', name: "Lokal 204", category: "Inne", color: "#9CA3AF", posX: 8, posZ: 6, width: 3, depth: 3, height: 2, rotY: 0.5 },
            { id: '203', name: "Lokal 203", category: "Moda", color: "#E67E22", posX: 11, posZ: -1, width: 6, depth: 8, height: 2, rotY: 0.5 },
            
            { id: '202', name: "Lokal 202", category: "Inne", color: "#9CA3AF", posX: 4.5, posZ: -5.5, width: 4, depth: 3, height: 2, rotY: -0.1 },
            { id: '201', name: "Lokal 201", category: "Sport", color: "#EF4444", posX: -2, posZ: -4, width: 8, depth: 4, height: 2, rotY: -0.1 },
            
            { id: '208', name: "Lokal 208", category: "Gastronomia", color: "#10B981", posX: 6.5, posZ: -0.5, width: 3, depth: 3, height: 1.5, rotY: 0.5 }
        ],
        "3": [
            // 3 Piętro
            { id: '333', name: "Lokal 333", category: "Usługi", color: "#3B82F6", posX: -8, posZ: 3, width: 4, depth: 5, height: 2, rotY: -0.15 },
            { id: '303', name: "Lokal 303", category: "Moda", color: "#E67E22", posX: -4, posZ: 5, width: 6, depth: 6, height: 2, rotY: -0.15 },
            { id: '302', name: "Lokal 302", category: "Sport", color: "#EF4444", posX: 1.5, posZ: 8, width: 8, depth: 3, height: 2, rotY: -0.2 },
            { id: '301', name: "Lokal 301", category: "Moda", color: "#E67E22", posX: 10, posZ: 1, width: 6, depth: 10, height: 2.5, rotY: 0.5 },
            
            { id: 'Zarzadca', name: "Zarządca Panoramy", category: "Inne", color: "#9CA3AF", posX: 8.5, posZ: -6.5, width: 5, depth: 2, height: 2, rotY: 0.5 },
            
            // Małe lokale od 334 do 346 w rzędzie
            ...Array.from({length: 13}, (_, i) => ({
                id: (334 + i).toString(),
                name: "Lokal " + (334 + i),
                category: "Usługi",
                color: "#3B82F6",
                posX: -6 + (i * 1.05),
                posZ: -3.5 - (i * 0.15),
                width: 0.9,
                depth: 2,
                height: 2,
                rotY: -0.1
            }))
        ]
    };
    
    let currentFloor = "0";
    let stores = floorsData[currentFloor];

    // Konfiguracja sceny
    const container = document.getElementById('three-container');
    
    const scene = new THREE.Scene();
    
    // Sprawdzenie motywu dla kolorów tła
    const isDarkMode = document.documentElement.classList.contains('dark') || window.matchMedia('(prefers-color-scheme: dark)').matches;
    const bgColor = isDarkMode ? 0x111827 : 0xf1f5f9; // Bardzo jasne tło
    scene.background = new THREE.Color(bgColor);
    scene.fog = new THREE.FogExp2(bgColor, 0.015);

    const camera = new THREE.PerspectiveCamera(40, container.clientWidth / container.clientHeight, 0.1, 1000);
    camera.position.set(0, 22, 28);
    camera.lookAt(0, 0, 0);

    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: "high-performance" });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.shadowMap.enabled = true;
    renderer.shadowMap.type = THREE.PCFSoftShadowMap;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.1;
    container.appendChild(renderer.domElement);

    const controls = new OrbitControls(camera, renderer.domElement);
    controls.enableDamping = true;
    controls.dampingFactor = 0.05;
    controls.maxPolarAngle = Math.PI / 2 - 0.05;
    controls.minDistance = 10;
    controls.maxDistance = 45;
    controls.maxPan = 10;

    const ambientLight = new THREE.AmbientLight(0xffffff, 0.7);
    scene.add(ambientLight);

    const hemiLight = new THREE.HemisphereLight(0xffffff, 0x444444, 0.5);
    hemiLight.position.set(0, 20, 0);
    scene.add(hemiLight);

    const dirLight = new THREE.DirectionalLight(0xffffff, 0.8);
    dirLight.position.set(15, 30, 15);
    dirLight.castShadow = true;
    dirLight.shadow.mapSize.width = 2048;
    dirLight.shadow.mapSize.height = 2048;
    dirLight.shadow.camera.left = -20;
    dirLight.shadow.camera.right = 20;
    dirLight.shadow.camera.top = 20;
    dirLight.shadow.camera.bottom = -20;
    dirLight.shadow.bias = -0.0001;
    scene.add(dirLight);

    const planGroup = new THREE.Group();
    scene.add(planGroup);

    // Podłoga galerii
    const floorGeometry = new THREE.PlaneGeometry(35, 25);
    const floorMaterial = new THREE.MeshStandardMaterial({ 
        color: isDarkMode ? 0x1f2937 : 0xffffff,
        roughness: 0.1, // Bardziej odblaskowa, czysta podłoga
        metalness: 0.05
    });
    const floor = new THREE.Mesh(floorGeometry, floorMaterial);
    floor.rotation.x = -Math.PI / 2;
    floor.receiveShadow = true;
    planGroup.add(floor);
    
    // Ozdobna siatka kafelków na podłodze
    const gridHelper = new THREE.GridHelper(35, 35, 0x000000, 0x000000);
    gridHelper.material.opacity = isDarkMode ? 0.2 : 0.05;
    gridHelper.material.transparent = true;
    gridHelper.position.y = 0.01;
    planGroup.add(gridHelper);

    // Ozdobne koło na środku (plac)
    const circleGeom = new THREE.CircleGeometry(2.5, 32);
    const circleMat = new THREE.MeshBasicMaterial({ 
        color: isDarkMode ? 0x374151 : 0xf1f5f9, 
        transparent: true, 
        opacity: 0.5 
    });
    const circleMesh = new THREE.Mesh(circleGeom, circleMat);
    circleMesh.rotation.x = -Math.PI / 2;
    circleMesh.position.set(0, 0.02, 0);
    
    // Zewnętrzny okrąg (obwódka)
    const edges = new THREE.EdgesGeometry(circleGeom);
    const circleLine = new THREE.LineSegments(edges, new THREE.LineBasicMaterial({ color: isDarkMode ? 0x6b7280 : 0x94a3b8 }));
    circleMesh.add(circleLine);
    planGroup.add(circleMesh);

    const storeMeshes = [];
    let storeLabels = [];
    let hoveredMesh = null;
    let selectedMesh = null;

    // Funkcja generująca modele 3D lokali dla bieżącego piętra
    function generateStores() {
        // Usunięcie starych lokali
        storeMeshes.forEach(mesh => {
            planGroup.remove(mesh);
            mesh.geometry.dispose();
            if(Array.isArray(mesh.material)) {
                mesh.material.forEach(m => m.dispose());
            } else {
                mesh.material.dispose();
            }
        });
        storeMeshes.length = 0;
        
        // Usunięcie starych etykiet HTML
        storeLabels.forEach(label => label.el.remove());
        storeLabels = [];
        
        if (selectedMesh) {
            selectedMesh = null;
        }
        hoveredMesh = null;
        const infoCard = document.getElementById('store-info-card');
        if (infoCard) {
            infoCard.classList.remove('opacity-100', 'translate-y-0', 'scale-100', 'pointer-events-auto');
            infoCard.classList.add('opacity-0', 'translate-y-[-20px]', 'scale-95', 'pointer-events-none');
        }

        stores.forEach(store => {
            // Główna bryła
            const geometry = new THREE.BoxGeometry(store.width - 0.2, store.height, store.depth - 0.2); 
            
            const isNorthRow = store.posZ < 0;
            const isIsland = store.posZ === 0;
            
            // Czysty, przezroczysty materiał jak ze szkła/akrylu
            const mainMaterial = new THREE.MeshStandardMaterial({ 
                color: isDarkMode ? 0x374151 : 0xffffff,
                roughness: 0.1,
                metalness: 0.1,
                transparent: true,
                opacity: 0.85
            });
            
            // Jeszcze bardziej przezroczyste fronty
            const glassMaterial = new THREE.MeshStandardMaterial({
                color: isDarkMode ? 0x4b5563 : 0xffffff,
                roughness: 0.05,
                metalness: 0.8,
                transparent: true,
                opacity: 0.4
            });

            const materials = [
                mainMaterial, // right
                mainMaterial, // left
                mainMaterial, // top
                mainMaterial, // bottom
                isNorthRow && !isIsland ? glassMaterial : mainMaterial, // front
                !isNorthRow && !isIsland ? glassMaterial : mainMaterial  // back
            ];
            
            if(isIsland) {
                materials[4] = glassMaterial;
                materials[5] = glassMaterial;
                materials[0] = glassMaterial;
                materials[1] = glassMaterial;
            }

            const mesh = new THREE.Mesh(geometry, materials);
            mesh.position.set(store.posX, store.height / 2, store.posZ);
            
            if(store.rotY) {
                mesh.rotation.y = store.rotY;
            }

            mesh.castShadow = true;
            mesh.receiveShadow = true;
            
            mesh.userData = store;
            mesh.userData.originalY = mesh.position.y;
            
            // Ciemne obramowanie (wireframe styl)
            const edges = new THREE.EdgesGeometry(geometry);
            const lineMaterial = new THREE.LineBasicMaterial({ 
                color: isDarkMode ? 0x9ca3af : 0x4b5563, // Ciemnoszary
                linewidth: 2, 
                transparent: true, 
                opacity: 0.8 
            });
            const line = new THREE.LineSegments(edges, lineMaterial);
            mesh.add(line);
            
            planGroup.add(mesh);
            storeMeshes.push(mesh);
            
            // Tworzenie etykiety HTML ("logo" na bloku)
            const labelDiv = document.createElement('div');
            labelDiv.className = 'absolute font-black uppercase pointer-events-none transform -translate-x-1/2 -translate-y-1/2 drop-shadow-sm tracking-widest text-center';
            labelDiv.textContent = store.name.replace('Lokal ', '');
            
            // Ustawienie wielkości fontu w zależności od wielkości lokalu (prosta logika)
            if (store.width > 5 || store.depth > 5) {
                labelDiv.classList.add('text-lg', 'sm:text-xl');
            } else if (store.width > 3) {
                labelDiv.classList.add('text-xs', 'sm:text-sm');
            } else {
                labelDiv.classList.add('text-[8px]', 'sm:text-[10px]');
            }
            
            // Kolor z kategorii - imitacja brandingu/loga
            labelDiv.style.color = store.color;
            
            container.appendChild(labelDiv);
            
            storeLabels.push({
                el: labelDiv,
                pos: new THREE.Vector3(store.posX, store.height + 0.1, store.posZ)
            });
        });
    }

    // Inicjalne generowanie
    generateStores();

    // Interakcje (Raycaster)
    const raycaster = new THREE.Raycaster();
    const mouse = new THREE.Vector2();

    // Funkcja animująca ruch klocka w osi Y
    function animateMeshY(mesh, targetY) {
        const startY = mesh.position.y;
        const startTime = Date.now();
        const duration = 250;
        
        function animate() {
            const now = Date.now();
            const progress = Math.min((now - startTime) / duration, 1);
            // Wykorzystanie funkcji cubic ease out
            const easeProgress = 1 - Math.pow(1 - progress, 3);
            
            mesh.position.y = startY + (targetY - startY) * easeProgress;
            
            if (progress < 1) {
                requestAnimationFrame(animate);
            }
        }
        animate();
    }

    const hoverTooltipEl = document.getElementById('hover-tooltip');

    function onMouseMove(event) {
        const rect = container.getBoundingClientRect();
        mouse.x = ((event.clientX - rect.left) / container.clientWidth) * 2 - 1;
        mouse.y = -((event.clientY - rect.top) / container.clientHeight) * 2 + 1;

        raycaster.setFromCamera(mouse, camera);
        const intersects = raycaster.intersectObjects(storeMeshes, true); // true = sprawdza też dzieci (krawędzie)

        if (intersects.length > 0) {
            // Upewnijmy się, że to Mesh z lokalu, a nie linia obwódki
            let mesh = intersects[0].object;
            if (mesh.type === 'LineSegments') {
                mesh = mesh.parent;
            }
            
            if (mesh && mesh.userData && mesh.userData.name) {
                // Pokaż tooltip z poprawną nazwą (np. "Lokal 106")
                hoverTooltipEl.textContent = mesh.userData.name;
                hoverTooltipEl.classList.remove('hidden');
                // Dopasuj pozycję do kursora
                hoverTooltipEl.style.left = (event.clientX - rect.left) + 'px';
                hoverTooltipEl.style.top = (event.clientY - rect.top - 15) + 'px';
                
                if (hoveredMesh !== mesh) {
                    if (hoveredMesh && hoveredMesh !== selectedMesh) {
                        hoveredMesh.material.forEach(mat => {
                            if (mat.emissive && mat.originalEmissive !== undefined) {
                                mat.emissive.setHex(mat.originalEmissive);
                            }
                        });
                        container.style.cursor = 'grab';
                    }
                    
                    hoveredMesh = mesh;
                    
                    if (hoveredMesh !== selectedMesh) {
                        container.style.cursor = 'pointer';
                        hoveredMesh.material.forEach(mat => {
                            if (mat.originalEmissive === undefined) {
                                mat.originalEmissive = mat.emissive ? mat.emissive.getHex() : 0x000000;
                            }
                            // Podświetlenie na czerwony kolor (jak na screenie) po najechaniu
                            if (mat.emissive) mat.emissive.setHex(0xef4444); 
                        });
                    }
                }
            }
        } else {
            hoverTooltipEl.classList.add('hidden');
            container.style.cursor = 'grab';
            if (hoveredMesh) {
                if (hoveredMesh !== selectedMesh) {
                    hoveredMesh.material.forEach(mat => {
                        if (mat.emissive && mat.originalEmissive !== undefined) {
                            mat.emissive.setHex(mat.originalEmissive);
                        }
                    });
                }
                hoveredMesh = null;
            }
        }
    }

    container.addEventListener('mouseleave', () => {
        hoverTooltipEl.classList.add('hidden');
    });

    // UI Elements
    const infoCard = document.getElementById('store-info-card');
    const storeNameEl = document.getElementById('store-name');
    const storeCatEl = document.getElementById('store-category');
    const storeDescEl = document.getElementById('store-description');
    const storeColorBadge = document.getElementById('store-color-badge');
    const closeBtn = document.getElementById('close-info');

    function hideInfoCard() {
        infoCard.classList.remove('opacity-100', 'translate-y-0', 'scale-100', 'pointer-events-auto');
        infoCard.classList.add('opacity-0', 'translate-y-[-20px]', 'scale-95', 'pointer-events-none');
        
        if (selectedMesh) {
            animateMeshY(selectedMesh, selectedMesh.userData.originalY);
            selectedMesh.material.forEach(mat => {
                if (mat.emissive && mat.originalEmissive !== undefined) {
                    mat.emissive.setHex(mat.originalEmissive);
                }
            });
            selectedMesh = null;
        }
    }

    function showInfoCard(store) {
        storeNameEl.textContent = store.name;
        storeCatEl.textContent = store.category;
        storeDescEl.textContent = store.desc;
        storeColorBadge.style.backgroundColor = store.color;
        
        infoCard.classList.remove('opacity-0', 'translate-y-[-20px]', 'scale-95', 'pointer-events-none');
        infoCard.classList.add('opacity-100', 'translate-y-0', 'scale-100', 'pointer-events-auto');
    }

    let isDragging = false;
    controls.addEventListener('change', () => { isDragging = true; });
    container.addEventListener('mousedown', () => { isDragging = false; });

    function onClick(event) {
        // Ignoruj kliknięcia przy przeciąganiu kamery
        if(isDragging) return;

        if (!hoveredMesh) {
            hideInfoCard();
            return;
        }

        if (selectedMesh === hoveredMesh) {
            // Ponowne kliknięcie - chowamy
            hideInfoCard();
            return;
        }

        // Odznacz stary
        if (selectedMesh) {
            animateMeshY(selectedMesh, selectedMesh.userData.originalY);
            selectedMesh.material.forEach(mat => {
                if (mat.emissive && mat.originalEmissive !== undefined) {
                    mat.emissive.setHex(mat.originalEmissive);
                }
            });
        }

        // Zaznacz nowy
        selectedMesh = hoveredMesh;
        selectedMesh.material.forEach(mat => mat.emissive && mat.emissive.setHex(0x555555)); 
        
        // Efektowna animacja podniesienia i małego "skoku" w Y
        animateMeshY(selectedMesh, selectedMesh.userData.originalY + 0.8);

        showInfoCard(selectedMesh.userData);
    }

    container.addEventListener('mousemove', onMouseMove);
    container.addEventListener('click', onClick);
    
    // Wsparcie dla urządzeń mobilnych (touch)
    let touchStartX = 0, touchStartY = 0;
    container.addEventListener('touchstart', (e) => {
        touchStartX = e.touches[0].clientX;
        touchStartY = e.touches[0].clientY;
    }, {passive: true});
    
    container.addEventListener('touchend', (e) => {
        const touchEndX = e.changedTouches[0].clientX;
        const touchEndY = e.changedTouches[0].clientY;
        
        // Jeśli było to tylko tapnięcie, bez przesuwania ekranu
        if(Math.abs(touchEndX - touchStartX) < 10 && Math.abs(touchEndY - touchStartY) < 10) {
            // Symuluj event kliknięcia dla raycastera
            const fakeEvent = {
                clientX: touchEndX,
                clientY: touchEndY
            };
            onMouseMove(fakeEvent);
            onClick(fakeEvent);
        }
    }, {passive: true});

    closeBtn.addEventListener('click', hideInfoCard);

    // Obsługa zmiany rozmiaru okna
    window.addEventListener('resize', () => {
        const width = container.clientWidth;
        const height = container.clientHeight;
        renderer.setSize(width, height);
        camera.aspect = width / height;
        camera.updateProjectionMatrix();
    });

    // Pętla animacji
    function animate() {
        requestAnimationFrame(animate);
        controls.update();
        
        // Rzutowanie etykiet HTML na współrzędne ekranu
        storeLabels.forEach(label => {
            const vector = label.pos.clone();
            vector.project(camera);
            
            // Sprawdzenie, czy element znajduje się przed kamerą
            if (vector.z > 1) {
                label.el.style.display = 'none';
            } else {
                label.el.style.display = 'block';
                const x = (vector.x * 0.5 + 0.5) * container.clientWidth;
                const y = (vector.y * -0.5 + 0.5) * container.clientHeight;
                label.el.style.left = `${x}px`;
                label.el.style.top = `${y}px`;
            }
        });

        renderer.render(scene, camera);
    }

    // Ukrywanie loadera natychmiast po załadowaniu
    const loader = document.getElementById('loading-overlay');
    if(loader) {
        loader.style.display = 'none';
        loader.remove();
    }
    
    // Obsługa przycisków wyboru piętra
    document.querySelectorAll('.floor-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            // Aktualizacja stylów przycisków
            document.querySelectorAll('.floor-btn').forEach(b => {
                b.classList.remove('active', 'bg-[#22c55e]', 'text-white');
                b.classList.add('hover:bg-gray-100');
            });
            
            const targetBtn = e.target;
            targetBtn.classList.add('active', 'bg-[#22c55e]', 'text-white');
            targetBtn.classList.remove('hover:bg-gray-100');
            
            // Zmiana piętra
            currentFloor = targetBtn.getAttribute('data-floor');
            stores = floorsData[currentFloor];
            generateStores();
            
            // Animacja "wpadnięcia" nowych modeli
            storeMeshes.forEach((mesh, index) => {
                const finalY = mesh.position.y;
                mesh.position.y = finalY + 5;
                setTimeout(() => {
                    const anim = setInterval(() => {
                        mesh.position.y -= 0.5;
                        if(mesh.position.y <= finalY) {
                            mesh.position.y = finalY;
                            clearInterval(anim);
                        }
                    }, 16);
                }, index * 20); // lekki efekt fali
            });
        });
    });

    // Wykonaj wejściową animację wjazdu budynku z góry
    planGroup.position.y = -5;
    const startY = -5;
    const targetY = 0;
    const startTime = Date.now();
    const duration = 1000;
    
    function introAnimate() {
        const now = Date.now();
        const progress = Math.min((now - startTime) / duration, 1);
        const easeProgress = 1 - Math.pow(1 - progress, 4); // Quartic ease out
        planGroup.position.y = startY + (targetY - startY) * easeProgress;
        
        if (progress < 1) requestAnimationFrame(introAnimate);
    }
    introAnimate();
    
    // Rozpocznij renderowanie natychmiast
    animate();

    // Zoom Controls
    document.getElementById('zoom-in').addEventListener('click', () => {
        const dist = camera.position.distanceTo(controls.target);
        if (dist > controls.minDistance) {
            camera.position.lerp(controls.target, 0.2);
            controls.update();
        }
    });
    
    document.getElementById('zoom-out').addEventListener('click', () => {
        const dist = camera.position.distanceTo(controls.target);
        if (dist < controls.maxDistance) {
            camera.position.lerp(controls.target, -0.2);
            controls.update();
        }
    });

    // Integracja logiki UI (wyszukiwarka, filtrowanie, klikanie z boku)
    let currentCategoryFilter = '';
    let currentSearchFilter = '';

    function renderSidebarStores() {
        const ul = document.getElementById('store-list-sidebar');
        ul.innerHTML = '';
        
        let allStores = [];
        for (const floor in floorsData) {
            floorsData[floor].forEach(s => allStores.push({...s, floorLevel: floor}));
        }
        
        if (currentCategoryFilter) {
            allStores = allStores.filter(s => s.category.toLowerCase() === currentCategoryFilter.toLowerCase() || currentCategoryFilter.toLowerCase().includes(s.category.toLowerCase()) || s.category.toLowerCase().includes(currentCategoryFilter.toLowerCase()));
        }
        if (currentSearchFilter) {
            allStores = allStores.filter(s => s.name.toLowerCase().includes(currentSearchFilter.toLowerCase()) || s.desc.toLowerCase().includes(currentSearchFilter.toLowerCase()));
        }
        
        allStores.sort((a,b) => a.name.localeCompare(b.name));
        
        allStores.forEach(store => {
            const li = document.createElement('li');
            li.className = 'cursor-pointer hover:text-indigo-600 flex justify-between items-center group py-2 border-b border-gray-100 last:border-0 transition-colors';
            li.innerHTML = `
                <div class="flex flex-col">
                    <span class="font-medium">${store.name}</span>
                    <span class="text-[10px] text-gray-400 mt-0.5">Poziom ${store.floorLevel} • ${store.category}</span>
                </div>
                <div class="w-2 h-2 rounded-full bg-red-500 opacity-0 group-hover:opacity-100 transition-opacity"></div>
            `;
            
            li.addEventListener('mouseenter', () => {
                const mesh = storeMeshes.find(m => m.userData.id === store.id && currentFloor == store.floorLevel);
                if (mesh) {
                    mesh.material.forEach(mat => {
                        if (mat.originalEmissive === undefined) mat.originalEmissive = mat.emissive ? mat.emissive.getHex() : 0x000000;
                        if (mat.emissive) mat.emissive.setHex(0xef4444); 
                    });
                }
            });
            
            li.addEventListener('mouseleave', () => {
                const mesh = storeMeshes.find(m => m.userData.id === store.id && currentFloor == store.floorLevel);
                if (mesh && mesh !== selectedMesh && mesh !== hoveredMesh) {
                    mesh.material.forEach(mat => {
                        if (mat.emissive && mat.originalEmissive !== undefined) mat.emissive.setHex(mat.originalEmissive);
                    });
                }
            });
            
            li.addEventListener('click', () => {
                if (currentFloor != store.floorLevel) {
                    // Kliknij guzik zmiany piętra
                    document.querySelector(`.floor-btn[data-floor="${store.floorLevel}"]`).click();
                    // Poczekaj na wygenerowanie modeli
                    setTimeout(() => {
                        const mesh = storeMeshes.find(m => m.userData.id === store.id);
                        if (mesh) triggerMeshSelect(mesh);
                    }, 600);
                } else {
                    const mesh = storeMeshes.find(m => m.userData.id === store.id);
                    if (mesh) triggerMeshSelect(mesh);
                }
            });
            
            ul.appendChild(li);
        });
    }

    function triggerMeshSelect(mesh) {
        if (selectedMesh) {
            animateMeshY(selectedMesh, selectedMesh.userData.originalY);
            selectedMesh.material.forEach(mat => {
                if (mat.emissive && mat.originalEmissive !== undefined) mat.emissive.setHex(mat.originalEmissive);
            });
        }
        
        selectedMesh = mesh;
        selectedMesh.material.forEach(mat => mat.emissive && mat.emissive.setHex(0x555555)); 
        animateMeshY(selectedMesh, selectedMesh.userData.originalY + 2);
        showInfoCard(selectedMesh.userData);
        
        // Płynne zogniskowanie kamery na obiekcie
        controls.target.copy(selectedMesh.position);
        controls.update();
    }

    // Inicjalizacja lewego panelu
    renderSidebarStores();

    // Event Listener: Kategorie
    document.querySelectorAll('#category-list li').forEach(li => {
        li.addEventListener('click', (e) => {
            // Reset stylów
            document.querySelectorAll('#category-list li').forEach(el => {
                const sp = el.querySelector('span');
                sp.classList.remove('font-bold', 'text-indigo-600');
                const div = el.querySelector('div');
                if(div) div.remove();
            });
            
            const target = e.currentTarget;
            target.querySelector('span').classList.add('font-bold', 'text-indigo-600');
            if(!target.querySelector('div')) {
                target.innerHTML += `<div class="w-2.5 h-2.5 rounded-full bg-red-500"></div>`;
            }
            
            currentCategoryFilter = target.getAttribute('data-category');
            renderSidebarStores();
        });
    });

    // Event Listener: Wyszukiwarka
    document.getElementById('search-input').addEventListener('input', (e) => {
        currentSearchFilter = e.target.value;
        renderSidebarStores();
    });

    // Event Listener: Ikony pomocnicze (Przełącznik)
    let showAuxIcons = false;
    document.querySelectorAll('.aux-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            document.querySelectorAll('.aux-btn').forEach(b => {
                b.classList.remove('bg-[#22c55e]', 'text-white');
                b.classList.add('hover:bg-gray-100', 'text-gray-700');
            });
            const targetBtn = e.target;
            targetBtn.classList.add('bg-[#22c55e]', 'text-white');
            targetBtn.classList.remove('hover:bg-gray-100', 'text-gray-700');
            
            showAuxIcons = targetBtn.getAttribute('data-val') === 'tak';
            // W przyszłości logikę rysowania dodatkowych ikon np. dla WC i Bankomatów,
            // na razie po prostu odświeżamy tooltipy.
        });
    });

    // Event Listener: Legenda (Kliknięcie podświetla na czerwono obiekty powiązane z klikniętą ikoną)
    document.querySelectorAll('#legend-list li').forEach(li => {
        li.addEventListener('click', () => {
            const legendText = li.textContent.trim().toLowerCase();
            let foundAny = false;
            
            storeMeshes.forEach(mesh => {
                const s = mesh.userData;
                // Proste dopasowywanie (np. klikniesz WC -> podświetli toalety, ATM -> bankomat)
                if (s.name.toLowerCase().includes(legendText) || 
                    s.category.toLowerCase().includes(legendText) || 
                    s.desc.toLowerCase().includes(legendText) || 
                    s.id.toLowerCase().includes(legendText)) {
                    
                    foundAny = true;
                    mesh.material.forEach(mat => {
                        if (mat.originalEmissive === undefined) mat.originalEmissive = mat.emissive ? mat.emissive.getHex() : 0x000000;
                        if (mat.emissive) mat.emissive.setHex(0xef4444);
                    });
                    
                    // Zdejmij podświetlenie po 2.5 sekundach
                    setTimeout(() => {
                        if (mesh !== selectedMesh && mesh !== hoveredMesh) {
                            mesh.material.forEach(mat => {
                                if (mat.emissive && mat.originalEmissive !== undefined) mat.emissive.setHex(mat.originalEmissive);
                            });
                        }
                    }, 2500);
                }
            });
            
            // Lekki feedback wizualny dla klikniętego elementu legendy
            if (foundAny) {
                const originalBg = li.style.backgroundColor;
                li.style.backgroundColor = '#fee2e2'; // jasnoczerwony
                li.style.borderRadius = '0.5rem';
                setTimeout(() => {
                    li.style.backgroundColor = originalBg;
                }, 1000);
            }
        });
    });
</script>
@endpush