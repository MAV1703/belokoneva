<x-app-layout>
	<x-slot:title>
		{{ $title ?? 'Товар — Анна Белоконева' }}
	</x-slot:title>

	<div class="bg-[#f5ebe1] py-10 sm:py-14">
		<div class="max-w-7xl mx-auto px-6 sm:px-10 lg:px-14">
			<livewire:product-page :product="$product" />
		</div>
	</div>

	<x-footer />
</x-app-layout>
