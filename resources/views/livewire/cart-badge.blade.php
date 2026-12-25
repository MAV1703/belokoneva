<span @class([
    'absolute -top-0.5 -right-1.5 min-w-[22px] h-[20px] px-1.5 rounded-full bg-[#d3a496] text-white text-xs font-medium flex items-center justify-center shadow-xs' => ! $compact,
    'absolute -top-0.5 -right-1 min-w-[20px] h-[18px] px-1 rounded-full bg-[#d3a496] text-white text-[11px] font-medium flex items-center justify-center' => $compact,
])>
    {{ $count }}
</span>
