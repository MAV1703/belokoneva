@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-[#35522d]']) }}>
        {{ $status }}
    </div>
@endif
