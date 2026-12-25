<div {{ $attributes->class('mt-1 px-0 w-full') }}
    x-transition:enter="transition ease-out duration-100 origin-top"
    x-transition:enter-start="transform opacity-0 scale-y-90"
    x-transition:enter-end="transform opacity-100 scale-y-100"
    x-transition:leave="transition ease-in duration-75 origin-top"
    x-transition:leave-start="transform opacity-100 scale-y-100"
    x-transition:leave-end="transform opacity-0 scale-y-90"
    x-cloak>
    <div
        class="relative max-h-56 overflow-y-auto rounded-xl border border-[#e2cfbe] bg-white shadow-lg">
        {{ $slot }}
    </div>
</div>
