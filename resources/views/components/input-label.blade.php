@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm text-[#473324]/80 mb-1.5']) }}>
    {{ $value ?? $slot }}
</label>
