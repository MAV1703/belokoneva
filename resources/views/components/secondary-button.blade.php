<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white border border-[#e2cfbe] font-medium text-sm text-[#473324] shadow-sm hover:bg-[#f5ebe1] focus:outline-none focus:ring-2 focus:ring-[#c88a7b] focus:ring-offset-2 disabled:opacity-60 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
