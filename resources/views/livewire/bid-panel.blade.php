<div class="space-y-6">
    <!-- Elevated Pearl Controller -->
    <div
        class="p-2 bg-white rounded-[3rem] border border-slate-200 shadow-[0_32px_64px_-16px_rgba(15,23,42,0.06)] overflow-hidden">
        <div
            class="p-10 space-y-12 relative overflow-hidden {{ $item->currentHighBid && $item->currentHighBid->user_id === auth()->id() ? 'bg-blue-50/30' : '' }}">

            <!-- Price Display -->
            <div class="relative text-center space-y-6">
                <div class="inline-flex flex-col items-center">
                    <p class="text-slate-400 text-[10px] font-black uppercase tracking-[0.5em] mb-4">Latest Valuation
                    </p>
                    <div class="flex items-center gap-4">
                        <span class="text-2xl md:text-3xl font-black font-outfit text-slate-200 italic">Rp</span>
                        <span class="text-5xl md:text-6xl font-black font-outfit tracking-tighter tabular-nums text-slate-900 break-all">
                            {{ number_format($item->currentHighBid->amount ?? $item->base_price, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                @if($item->currentHighBid && $item->currentHighBid->user_id === auth()->id())
                    <div
                        class="py-3 px-8 bg-blue-600 rounded-full inline-flex items-center gap-3 shadow-lg shadow-blue-500/20 animate-bounce transition-all">
                        <span class="w-1.5 h-1.5 rounded-full bg-white animate-ping"></span>
                        <span class="text-white font-black text-[11px] uppercase tracking-widest leading-none">Your Offer is
                            Leading 🏆</span>
                    </div>
                @elseif($item->currentHighBid)
                    <div class="flex items-center justify-center gap-3">
                        <span class="text-slate-400 font-bold uppercase tracking-tight text-[11px]">Current Top Holder:
                            <span class="text-slate-900">{{ $item->currentHighBid->user->name }}</span></span>
                    </div>
                @endif
            </div>

            <!-- Solid Dark Action Button (High Contrast) -->
            <button wire:click="placeBid"
                class="w-full py-12 rounded-[2.5rem] bg-slate-900 text-white shadow-2xl transition-all duration-300 hover:bg-slate-800 hover:scale-[1.01] active:scale-95 group relative overflow-hidden">
                <div class="relative z-10 flex flex-col items-center gap-1">
                    <span
                        class="text-[10px] font-black tracking-[0.4em] uppercase opacity-40 group-hover:opacity-60 transition-opacity">MAKE
                        NEW OFFER</span>
                    <span class="text-2xl md:text-3xl font-black font-outfit tabular-nums tracking-tighter italic break-all">
                        Rp
                        {{ number_format(($item->currentHighBid->amount ?? $item->base_price) + $item->bid_increment, 0, ',', '.') }}
                    </span>
                </div>
                <!-- Subtle Gradient Glow -->
                <div
                    class="absolute inset-0 bg-gradient-to-r from-blue-500/0 via-white/5 to-blue-500/0 -translate-x-full group-hover:translate-x-full transition-transform duration-[1s]">
                </div>
            </button>
        </div>
    </div>

    <!-- Feed Section -->
    <div class="px-2">
        <div class="bg-white rounded-[2.5rem] p-10 border border-slate-100 shadow-sm">
            <div class="flex items-center justify-between mb-10">
                <h3 class="text-[11px] font-black uppercase tracking-[0.4em] text-slate-400">Stream Activity</h3>
                <span
                    class="text-[10px] font-black text-slate-300 uppercase tracking-widest">{{ $item->bids()->count() }}
                    Signals</span>
            </div>

            <div class="space-y-8">
                @forelse($item->bids()->with('user')->latest()->take(3)->get() as $index => $bid)
                    <div class="flex items-center justify-between animate-slide-in-right"
                        style="animation-delay: {{ $index * 0.1 }}s">
                        <div class="flex items-center gap-5">
                            <div
                                class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-xs font-black border border-slate-200 text-slate-900 shadow-sm">
                                {{ substr($bid->user->name, 0, 1) }}
                            </div>
                            <div class="min-w-0">
                                <p class="text-sm font-black text-slate-900 italic tracking-tighter truncate">{{ $bid->user->name }}
                                </p>
                                <p class="text-[10px] uppercase font-bold text-slate-400 tracking-tight">
                                    {{ $bid->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span class="text-lg font-black font-outfit text-slate-900 italic tabular-nums">
                            Rp {{ number_format($bid->amount, 0, ',', '.') }}
                        </span>
                    </div>
                @empty
                    <div class="text-center py-10 border-2 border-dashed border-slate-50 rounded-[2.5rem]">
                        <p class="text-[10px] font-bold uppercase tracking-widest text-slate-300 italic">Waiting for initial
                            bid signals...</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <style>
        @keyframes slide-in-right {
            from {
                opacity: 0;
                transform: translateX(20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .animate-slide-in-right {
            animation: slide-in-right 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
</div>