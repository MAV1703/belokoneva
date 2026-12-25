<section
    x-data="{
        idx: 0,
        scrollBy(dir) { const c = $refs.track.children[0]; $refs.track.scrollBy({ left: dir * (c ? c.offsetWidth + 16 : 300), behavior: 'smooth' }); },
        goTo(i) { const el = $refs.track.children[i]; if (el) $refs.track.scrollTo({ left: el.offsetLeft - ($refs.track.clientWidth - el.clientWidth) / 2, behavior: 'smooth' }); },
        sync() { const t = $refs.track; let best = 0, bd = Infinity; Array.from(t.children).forEach((c, i) => { const d = Math.abs(c.offsetLeft - t.scrollLeft); if (d < bd) { bd = d; best = i; } }); this.idx = best; }
    }"
    class="bg-[#e6d1be] py-8 sm:py-10"
>
    <div class="w-full px-3 sm:px-5">
        <div class="relative">
            <div
                x-ref="track"
                x-on:scroll.throttle.100ms="sync"
                class="flex gap-4 sm:gap-5 overflow-x-auto snap-x snap-mandatory pb-2 [justify-content:safe_center] [scrollbar-width:none] [&::-webkit-scrollbar]:hidden"
            >
                @foreach ($categories as $category)
                    <livewire:category-card :category="$category" :key="$category->id" />
                @endforeach
            </div>

            @if ($categories->count() > 3)
                <button
                    type="button"
                    x-on:click="scrollBy(-1)"
                    aria-label="Назад"
                    class="flex absolute left-1 sm:-left-4 top-1/2 -translate-y-1/2 w-9 h-9 items-center justify-center text-[#473324]/70 hover:text-[#473324] transition z-10"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m15 18-6-6 6-6" />
                    </svg>
                </button>
                <button
                    type="button"
                    x-on:click="scrollBy(1)"
                    aria-label="Вперёд"
                    class="flex absolute right-1 sm:-right-4 top-1/2 -translate-y-1/2 w-9 h-9 items-center justify-center text-[#473324]/70 hover:text-[#473324] transition z-10"
                >
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="m9 18 6-6-6-6" />
                    </svg>
                </button>
            @endif

            @if ($categories->count() > 3)
                <div class="flex justify-center gap-1.5 mt-3">
                    @foreach ($categories as $i => $category)
                        <button
                            type="button"
                            @click="goTo({{ $i }})"
                            :class="idx === {{ $i }} ? 'bg-[#c88a7b] w-5' : 'bg-[#dbc9bb] w-2.5'"
                            class="h-2.5 rounded-full transition-all"
                            aria-label="Категория {{ $i + 1 }}"
                        ></button>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</section>
