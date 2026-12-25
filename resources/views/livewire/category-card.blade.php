<a
    href="{{ route('catalog.category', $category->slug) }}"
    class="group snap-start shrink-0 w-[60%] sm:w-52 rounded-2xl overflow-hidden bg-[#d8bda6] border border-[#dbc9bb] shadow-sm hover:shadow-md hover:-translate-y-0.5 transition"
>
    <div class="aspect-[3/4] overflow-hidden bg-[#f0e3d7]">
        @if ($category->image)
            <img
                src="{{ asset('storage/' . $category->image) }}"
                alt="{{ $category->name }}"
                class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                loading="lazy"
            >
        @endif
    </div>
    <div class="px-4 py-3.5">
        <h3 class="font-serif text-lg text-[#473324] leading-snug text-center">
            {{ $category->name }}
        </h3>
    </div>
</a>
