@props(['result', 'textAttribute'])

<div {{ $attributes }}>
    <div class="px-3.5 py-2 text-sm text-[#473324]">
        {{ $result[$textAttribute] ?? $result }}
    </div>
</div>
