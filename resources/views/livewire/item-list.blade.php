<div class="min-h-screen bg-slate-100/50 text-slate-900 font-inter selection:bg-slate-900 selection:text-white">
    <div class="max-w-md mx-auto px-6 py-10 space-y-8 pb-32">
        <!-- Pearl Header -->
        <header class="flex justify-between items-center animate-fade-in">
            <div class="space-y-1">
                <h1 class="text-3xl font-black font-outfit tracking-tighter leading-none text-slate-900">
                    LELANG<span class="text-slate-400">.LIVE</span>
                </h1>
                <div class="flex items-center gap-2">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 shadow-[0_0_10px_rgba(59,130,246,0.5)]"></span>
                    <span class="text-[10px] font-black uppercase tracking-[0.2em] text-slate-400">Authenticated Protocol</span>
                </div>
            </div>
            
            <button wire:click="logout" class="p-3 bg-white rounded-2xl border border-slate-200 hover:bg-slate-50 transition-all shadow-sm active:scale-95 group">
                <svg class="w-5 h-5 text-slate-400 group-hover:text-red-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
            </button>
        </header>

        @if($activeItem)
            <!-- Gallery Presentation Area -->
            <div class="space-y-6 animate-slide-up">
                <div class="group relative">
                    <!-- Soft Depth Shadow -->
                    <div class="absolute -inset-2 bg-slate-900/5 rounded-[3.5rem] blur-2xl opacity-50 transition-opacity duration-1000 group-hover:opacity-100"></div>
                    
                    <div class="relative bg-white rounded-[3rem] overflow-hidden border border-slate-200 shadow-[0_32px_64px_-16px_rgba(15,23,42,0.08)] transition-all duration-500 group-hover:-translate-y-1">
                        <!-- Image Presentation -->
                        <div class="aspect-[4/5] relative bg-slate-50 overflow-hidden">
                            @if($activeItem->image_path)
                                <img src="{{ asset('storage/' . $activeItem->image_path) }}" class="w-full h-full object-cover grayscale-[0.2] transition-all duration-[2s] group-hover:grayscale-0 group-hover:scale-105">
                            @else
                                <div class="w-full h-full flex flex-col items-center justify-center bg-white border-b border-slate-50">
                                    <svg class="w-20 h-20 text-slate-100 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                                    <span class="text-slate-200 font-black uppercase text-[10px] tracking-[0.4em]">Visual Pending</span>
                                </div>
                            @endif
                            
                            <!-- Balanced Overlays -->
                            <div class="absolute top-6 left-6 flex flex-col gap-2">
                                <span class="bg-white/95 backdrop-blur-md text-slate-900 text-[9px] font-black px-4 py-2 rounded-xl uppercase tracking-widest shadow-sm border border-slate-100">Lot In Progress</span>
                                @if($activeItem->bids_count > 0)
                                    <span class="bg-blue-600 text-white text-[9px] font-black px-4 py-2 rounded-xl uppercase tracking-widest shadow-lg shadow-blue-500/20">Active Interest 🔥</span>
                                @endif
                            </div>
                        </div>

                        <!-- Refined Descriptions -->
                        <div class="p-10 space-y-4">
                            <h2 class="text-4xl font-black font-outfit text-slate-900 tracking-tight leading-none italic group-hover:tracking-tighter transition-all duration-500">
                                {{ $activeItem->name }}
                            </h2>
                            <p class="text-slate-500 text-sm leading-relaxed line-clamp-2 font-medium">
                                {{ $activeItem->description }}
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Interactive Zone -->
                <div class="animate-slide-up-slow">
                    @livewire('bid-panel', ['itemId' => $activeItem->id])
                </div>
            </div>
        @else
            <!-- Soft Empty State -->
            <div class="flex flex-col items-center justify-center py-32 text-center">
                <div class="w-28 h-28 bg-white rounded-[2.5rem] border border-slate-200 flex items-center justify-center shadow-xl shadow-slate-200/50 mb-10 group overflow-hidden relative">
                    <div class="absolute inset-0 bg-slate-50 translate-y-full group-hover:translate-y-0 transition-transform duration-500"></div>
                    <span class="text-6xl relative z-10 transition-transform duration-500 group-hover:scale-110">⏳</span>
                </div>
                <h2 class="text-2xl font-black font-outfit tracking-tight text-slate-900 mb-3 uppercase italic">Awaiting Next Lot</h2>
                <p class="text-slate-400 text-[11px] font-bold uppercase tracking-[0.2em]">Live auction pipeline synchronizing</p>
            </div>
        @endif
    </div>

    <style>
        @keyframes slide-up { from { opacity: 0; transform: translateY(40px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes fade-in { from { opacity: 0; } to { opacity: 1; } }
        .animate-slide-up { animation: slide-up 1s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        .animate-slide-up-slow { animation: slide-up 1.2s cubic-bezier(0.16, 1, 0.3, 1) 0.1s backwards; }
        .animate-fade-in { animation: fade-in 1.5s ease-out forwards; }
    </style>
</div>