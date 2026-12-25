@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-xl border-[#e2cfbe] bg-white px-3.5 py-2.5 text-sm text-[#473324] placeholder-[#473324]/40 shadow-sm focus:border-[#c88a7b] focus:ring-[#c88a7b] disabled:opacity-60']) }}>
