<input
    type="text"
    autocomplete="off"
    {{ $attributes->class('w-full pl-4 pr-4 py-2.5 rounded-xl border border-[#e2cfbe] bg-white text-sm text-[#473324] placeholder-[#473324]/40 shadow-inner leading-5 focus:outline-none focus:border-[#c88a7b] focus:ring-1 focus:ring-[#c88a7b] disabled:bg-[#f5ebe1]') }}
    x-bind:class="[selected ? 'pr-9' : 'pr-4']"
    x-bind:disabled="selected" />
