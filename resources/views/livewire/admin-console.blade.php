<div class="min-h-screen bg-slate-100 text-slate-900 font-inter">
    <div class="max-w-6xl mx-auto px-6 py-12 space-y-12">
        <!-- Pearl Dashboard Header -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-8 animate-fade-in">
            <div class="space-y-2">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 bg-white rounded-3xl flex items-center justify-center border border-slate-200 shadow-xl">
                        <svg class="w-8 h-8 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                    </div>
                    <h1 class="text-5xl font-black font-outfit italic tracking-tighter text-slate-900 uppercase">Control <span class="text-slate-400">Pearl</span></h1>
                </div>
                <p class="text-slate-400 text-[11px] font-black uppercase tracking-[0.5em] ml-1">Administrative Node Active</p>
            </div>
            
            <div class="flex items-center gap-6">
                <div class="px-8 py-4 bg-white rounded-[2rem] flex items-center gap-4 border border-slate-200 shadow-lg">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full {{ $state->is_active ? 'bg-blue-400' : 'bg-slate-300' }} opacity-75 rounded-full"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 {{ $state->is_active ? 'bg-blue-500' : 'bg-slate-400' }}"></span>
                    </span>
                    <span class="text-[11px] font-black uppercase tracking-widest text-slate-500">
                        {{ $state->is_active ? 'Streaming Live' : 'Systems Ready' }}
                    </span>
                </div>
                
                <button wire:click="logout" class="p-5 bg-white rounded-[2rem] border border-slate-200 hover:bg-slate-50 transition-all shadow-lg active:scale-95 group">
                    <svg class="w-6 h-6 text-slate-400 group-hover:text-red-500 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            <!-- MAIN OPS (Left 2/3) -->
            <div class="lg:col-span-2 space-y-12 animate-slide-up">
                <!-- Create New Lot Form -->
                <div class="relative group">
                    <div class="absolute -inset-2 bg-blue-500/5 rounded-[4rem] blur-3xl opacity-30"></div>
                    <div class="relative bg-white rounded-[3.5rem] p-12 border border-slate-200 shadow-2xl overflow-hidden">
                        <div class="flex items-center justify-between mb-12">
                            <h2 class="text-[11px] font-black uppercase tracking-[0.6em] text-slate-300">Phase 01: Create New Lot</h2>
                            @if (session()->has('message'))
                                <span class="text-[10px] font-black text-blue-500 uppercase tracking-widest animate-pulse">{{ session('message') }}</span>
                            @endif
                        </div>

                        <form wire:submit.prevent="saveItem" class="space-y-10">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                                <div class="space-y-4">
                                    <label class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 ml-4">Item Identity</label>
                                    <input type="text" wire:model="name" placeholder="Lot Name (e.g. Vintage Rolex)" 
                                           class="w-full px-8 py-6 bg-slate-50 border-none rounded-[2rem] text-slate-900 font-bold placeholder:text-slate-300 focus:ring-2 focus:ring-slate-900 transition-all shadow-inner">
                                    @error('name') <span class="text-[10px] text-red-500 font-bold uppercase tracking-widest ml-4">{{ $message }}</span> @enderror
                                </div>
                                <div class="space-y-4">
                                    <label class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 ml-4">Valuation Protocol</label>
                                    <div class="flex gap-4">
                                        <div class="flex-1 relative">
                                            <span class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-300 font-bold text-sm">Rp</span>
                                            <input type="number" wire:model="base_price" placeholder="Base Price" 
                                                   class="w-full pl-14 pr-8 py-6 bg-slate-50 border-none rounded-[2rem] text-slate-900 font-bold placeholder:text-slate-300 focus:ring-2 focus:ring-slate-900 transition-all shadow-inner">
                                            @error('base_price') <span class="text-[10px] text-red-500 font-bold uppercase tracking-widest ml-4">{{ $message }}</span> @enderror
                                        </div>
                                        <div class="flex-1 relative">
                                            <span class="absolute left-6 top-1/2 -translate-y-1/2 text-slate-300 font-bold text-sm">Rp</span>
                                            <input type="number" wire:model="bid_increment" placeholder="Bid Step" 
                                                   class="w-full pl-14 pr-8 py-6 bg-slate-50 border-none rounded-[2rem] text-slate-900 font-bold placeholder:text-slate-300 focus:ring-2 focus:ring-slate-900 transition-all shadow-inner">
                                            @error('bid_increment') <span class="text-[10px] text-red-500 font-bold uppercase tracking-widest ml-4">{{ $message }}</span> @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <label class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 ml-4">Detailed Specifications</label>
                                <textarea wire:model="description" placeholder="Technical details, condition, provenance..." rows="3"
                                          class="w-full px-8 py-6 bg-slate-50 border-none rounded-[2.5rem] text-slate-900 font-bold placeholder:text-slate-300 focus:ring-2 focus:ring-slate-900 transition-all shadow-inner"></textarea>
                                @error('description') <span class="text-[10px] text-red-500 font-bold uppercase tracking-widest ml-4">{{ $message }}</span> @enderror
                            </div>

                            <div class="flex flex-col md:flex-row items-center gap-10">
                                <div class="flex-1 w-full space-y-4">
                                    <label class="text-[10px] font-black uppercase tracking-[0.3em] text-slate-400 ml-4">Visual Registration</label>
                                    <div class="relative group/upload">
                                        <input type="file" wire:model="image" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                                        <div class="w-full px-8 py-10 bg-slate-50 border-2 border-dashed border-slate-200 rounded-[2.5rem] flex items-center justify-center gap-4 group-hover/upload:border-slate-900 transition-all group-hover/upload:bg-white shadow-inner">
                                            <svg class="w-6 h-6 text-slate-300 group-hover/upload:text-slate-900 transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                            <span class="text-[10px] font-black uppercase tracking-widest text-slate-400 group-hover/upload:text-slate-900">Select Item Visual</span>
                                        </div>
                                    </div>
                                    @error('image') <span class="text-[10px] text-red-500 font-bold uppercase tracking-widest ml-4">{{ $message }}</span> @enderror
                                </div>

                                @if ($image)
                                    <div class="w-32 h-32 rounded-[2.5rem] overflow-hidden border border-slate-200 shadow-xl animate-scale-in">
                                        <img src="{{ $image->temporaryUrl() }}" class="w-full h-full object-cover">
                                    </div>
                                @endif

                                <button type="submit" wire:loading.attr="disabled"
                                        class="px-12 py-8 bg-slate-900 text-white rounded-[2.5rem] font-black font-outfit italic tracking-tighter uppercase transition-all duration-500 hover:bg-slate-800 shadow-[0_20px_40px_-10px_rgba(15,23,42,0.3)] hover:-translate-y-1 active:scale-95 disabled:opacity-50">
                                    <span wire:loading.remove>Stage New Lot</span>
                                    <span wire:loading>Processing...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="relative group">
                    <div class="absolute -inset-2 bg-slate-900/5 rounded-[4rem] blur-3xl opacity-30"></div>
                    
                    <div class="relative bg-white rounded-[3.5rem] p-12 border border-slate-200 shadow-2xl overflow-hidden">
                        <div class="flex items-center justify-between mb-12">
                            <h2 class="text-[11px] font-black uppercase tracking-[0.6em] text-slate-300">Active Stage Management</h2>
                            <div class="flex items-center gap-2">
                                <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Protocol V2.0</span>
                            </div>
                        </div>
                        
                        @if($state->currentItem)
                            <div class="flex flex-col md:flex-row gap-16">
                                <div class="w-full md:w-5/12 aspect-square bg-slate-50 rounded-[3rem] overflow-hidden border border-slate-100 shadow-inner group">
                                    @if($state->currentItem->image_path)
                                        <img src="{{ asset('storage/' . $state->currentItem->image_path) }}" class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center bg-white border-b border-slate-50">
                                            <svg class="w-20 h-20 text-slate-100" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                                        </div>
                                    @endif
                                </div>
                                
                                <div class="flex-1 space-y-12">
                                    <div>
                                        <h3 class="text-4xl md:text-5xl font-black font-outfit text-slate-900 tracking-tighter leading-none italic mb-8 uppercase">{{ $state->currentItem->name }}</h3>
                                        <p class="text-slate-500 text-sm leading-relaxed max-w-sm">{{ $state->currentItem->description }}</p>
                                    </div>
                                    
                                    <div class="grid grid-cols-2 gap-8">
                                        <div class="p-6 md:p-8 bg-slate-50 rounded-[2.5rem] border border-slate-100 shadow-sm relative overflow-hidden group">
                                            <div class="absolute inset-0 bg-white translate-x-full group-hover:translate-x-0 transition-transform duration-500"></div>
                                            <div class="relative z-10">
                                                <p class="text-[10px] font-black uppercase text-slate-400 tracking-[0.3em] mb-3">Base Value</p>
                                                <p class="text-xl md:text-2xl font-black text-slate-900 italic tabular-nums">Rp {{ number_format($state->currentItem->base_price, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                        <div class="p-6 md:p-8 bg-blue-50/50 rounded-[2.5rem] border border-blue-100/50 shadow-sm relative overflow-hidden group">
                                            <div class="absolute inset-0 bg-blue-600 translate-x-full group-hover:translate-x-0 transition-transform duration-500"></div>
                                            <div class="relative z-10">
                                                <p class="text-[10px] font-black uppercase text-blue-400 group-hover:text-blue-200 tracking-[0.3em] mb-3">Bid Step</p>
                                                <p class="text-xl md:text-2xl font-black text-blue-600 group-hover:text-white italic tabular-nums transition-colors">+{{ number_format($state->currentItem->bid_increment, 0, ',', '.') }}</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Industrial Controls -->
                            <div class="mt-16 pt-12 border-t border-slate-100 flex gap-8">
                                @if($state->is_active)
                                    <button wire:click="closeAuction" class="flex-1 py-10 bg-red-50 text-red-600 rounded-[2.8rem] border border-red-200 font-black font-outfit text-2xl italic tracking-tighter uppercase transition-all duration-500 hover:bg-red-600 hover:text-white shadow-xl active:scale-95">
                                        CLOSE SESSION
                                    </button>
                                @else
                                    <button wire:click="openAuction({{ $state->current_item_id }})" class="flex-1 py-10 bg-slate-900 text-white rounded-[2.8rem] font-black font-outfit text-3xl italic tracking-tighter uppercase transition-all duration-500 hover:bg-slate-800 shadow-[0_32px_64px_-16px_rgba(15,23,42,0.3)] hover:-translate-y-1 active:scale-95 leading-none">
                                        ACTIVATE BIDDING
                                    </button>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- SIGNAL MONITOR -->
                <div class="bg-white rounded-[3.5rem] p-12 border border-slate-200 shadow-xl overflow-hidden">
                    <div class="flex items-center justify-between mb-12">
                        <h3 class="text-[11px] font-black uppercase tracking-[0.6em] text-slate-400">Incoming Signal Stream</h3>
                        <div class="flex items-center gap-4">
                            <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">{{ $state->currentItem ? $state->currentItem->bids()->count() : 0 }} TOTAL</span>
                        </div>
                    </div>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        @if($state->currentItem)
                            @forelse($state->currentItem->bids()->with('user')->latest()->take(4)->get() as $index => $bid)
                                <div class="flex items-center justify-between p-8 rounded-[2.5rem] bg-slate-50 border {{ $index === 0 ? 'border-slate-900' : 'border-slate-100' }} transition-all duration-500 hover:bg-white hover:shadow-xl group">
                                    <div class="flex items-center gap-8">
                                        <div class="w-14 h-14 rounded-2xl bg-white flex items-center justify-center text-sm font-black border border-slate-200 group-hover:border-slate-900 transition-colors">
                                            {{ substr($bid->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-black text-slate-900 italic tracking-tighter text-2xl leading-none mb-2 uppercase">{{ $bid->user->name }}</p>
                                            <p class="text-[10px] uppercase font-bold text-slate-400 tracking-widest">{{ $bid->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-2xl font-black font-outfit text-slate-400 group-hover:text-slate-900 transition-colors italic tabular-nums leading-none">Rp {{ number_format($bid->amount, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                            @empty
                                <div class="col-span-2 py-24 text-center border-2 border-dashed border-slate-100 rounded-[3rem]">
                                    <p class="text-slate-300 font-black uppercase tracking-[0.5em] italic text-xs">Awaiting lot activation...</p>
                                </div>
                            @endforelse
                        @endif
                    </div>
                </div>
            </div>

            <!-- QUEUE PIPELINE (Right 1/3) -->
            <div class="space-y-12 animate-slide-up-slow">
                <div class="bg-white rounded-[3.5rem] p-10 border border-slate-200 shadow-xl">
                    <h3 class="text-[11px] font-black uppercase tracking-[0.7em] text-slate-400 mb-12">Session Layout</h3>
                    <div class="space-y-8">
                        @foreach($items as $item)
                            <div class="group p-8 rounded-[3rem] border transition-all duration-500 relative overflow-hidden {{ $state->current_item_id == $item->id ? 'bg-slate-900 border-transparent shadow-2xl' : 'bg-slate-50 border-slate-100 hover:border-slate-300' }}">
                                <div class="relative flex justify-between items-start mb-8">
                                    <div class="max-w-[180px]">
                                        <h4 class="font-black italic tracking-tighter text-2xl leading-tight uppercase {{ $state->current_item_id == $item->id ? 'text-white' : 'text-slate-900' }}">{{ $item->name }}</h4>
                                        <div class="mt-4 inline-flex px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest {{ $state->current_item_id == $item->id ? 'bg-white/10 text-white' : 'bg-slate-200 text-slate-400' }}">
                                            {{ $item->status }}
                                        </div>
                                    </div>
                                </div>
                                <button wire:click="openAuction({{ $item->id }})" 
                                        class="w-full py-6 rounded-[2rem] text-[11px] font-black uppercase tracking-[0.5em] transition-all duration-500 {{ $state->current_item_id == $item->id ? 'bg-white text-slate-900 shadow-xl' : 'bg-slate-200 text-slate-500 hover:bg-slate-900 hover:text-white' }}">
                                    {{ $state->current_item_id == $item->id ? 'READY' : 'STAGE LOT' }}
                                </button>
                            </div>
                        @endforeach
                    </div>
                </div>
                
                <div class="p-12 bg-white rounded-[3rem] border border-slate-200 text-center shadow-xl relative overflow-hidden">
                    <div class="absolute inset-0 bg-slate-50 translate-x-full group-hover:translate-x-0 transition-transform duration-700"></div>
                    <div class="relative z-10 text-[11px] font-black uppercase tracking-[0.6em] text-slate-300">Operational Stack Solid</div>
                </div>
            </div>
        </div>
    </div>
</div>