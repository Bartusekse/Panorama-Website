<section class="py-24 bg-white relative">
    <div class="max-w-7xl mx-auto px-6">
        <div class="relative bg-slate-50 rounded-[3rem] p-10 md:p-16 overflow-hidden border border-slate-100 shadow-sm">
            {{-- Subtelna poświata – pasująca do reszty --}}
            <div class="absolute -top-32 -right-32 w-96 h-96 bg-[#E67E22]/5 blur-[100px] rounded-full"></div>

            <div class="relative z-10 grid lg:grid-cols-2 gap-12 items-center">
                <div>
                    {{-- Delikatny badge bez animacji --}}
                    <div class="inline-flex items-center gap-2 bg-white border border-slate-200 px-4 py-1.5 rounded-full text-[10px] font-bold text-[#E67E22] uppercase tracking-wider mb-8 shadow-sm">
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        Twoja wizyta w Panoramie
                    </div>

                    <h2 class="text-3xl md:text-5xl font-black text-slate-800 mb-6 leading-[1.2] tracking-tight">
                        Centrum zakupów<br>
                        <span class="text-[#E67E22]">i dobrych emocji.</span>
                    </h2>

                    <p class="text-slate-500 text-lg mb-10 max-w-md leading-relaxed">
                        Zakupy, rozrywka i relaks – wszystko w jednym miejscu. Sprawdź ofertę i zaplanuj wizytę.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <a href="/sklepy" class="group inline-flex items-center justify-center gap-2 bg-[#E67E22] text-white hover:bg-[#D35400] px-8 py-3.5 rounded-xl font-bold text-sm uppercase tracking-wider transition-all shadow-md">
                            Zobacz sklepy
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        <a href="/kontakt" class="group inline-flex items-center justify-center gap-2 bg-white border border-slate-200 text-slate-700 hover:border-[#E67E22] hover:text-[#E67E22] px-8 py-3.5 rounded-xl font-bold text-sm uppercase tracking-wider transition-all shadow-sm">
                            Kontakt i dojazd
                            <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </div>

                {{-- Karta z informacjami praktycznymi – bez liczb, bez pasków --}}
                <div class="lg:flex justify-end">
                    <div class="bg-white border border-slate-200 rounded-2xl p-6 w-full max-w-sm shadow-sm">
                        <div class="flex items-start gap-4 mb-6">
                            <div class="w-12 h-12 bg-[#E67E22]/10 rounded-xl flex items-center justify-center flex-shrink-0">
                                <svg class="w-6 h-6 text-[#E67E22]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Godziny otwarcia</p>
                                <p class="text-slate-800 font-bold text-base">Poniedziałek – Sobota: 10:00–21:00</p>
                                <p class="text-slate-500 text-sm">Niedziele handlowe: 10:00–20:00</p>
                            </div>
                        </div>
                        <div class="pt-4 border-t border-slate-100">
                            <p class="text-slate-600 text-sm font-medium">ul. Górczyńska 23, 66-400 Gorzów Wlkp.</p>
                            <p class="text-slate-500 text-xs mt-1">Ponad 100 sklepów i punktów usługowych</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>