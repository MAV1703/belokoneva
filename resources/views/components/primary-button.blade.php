<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-6 py-2.5 rounded-xl bg-[#c88a7b] border border-transparent font-medium text-sm text-white hover:bg-[#b97868] focus:bg-[#b97868] active:bg-[#a96a5c] focus:outline-none focus:ring-2 focus:ring-[#c88a7b] focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-60']) }}>
    {{ $slot }}
</button>
