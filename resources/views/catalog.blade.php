<x-app-layout>
	<x-slot:title>
		{{ $title ?? 'Каталог — Анна Белоконева' }}
	</x-slot:title>

	<x-hero button-text="На главную →" button-href="{{ route('main') }}" />

	<div class="bg-[#f5ebe1] py-10 sm:py-14">
		<div class="max-w-7xl mx-auto px-6 sm:px-10 lg:px-14">
			<livewire:catalog-products :category="$category ?? null" />
		</div>
	</div>

	<livewire:product-edit-modal />

	<x-footer />
</x-app-layout>
