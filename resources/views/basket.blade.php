<x-app-layout>
	<x-slot:title>
		{{ $title ?? 'Корзина — Анна Белоконева' }}
	</x-slot:title>

	<div class="bg-[#f5ebe1] py-10 sm:py-14">
		<div class="max-w-7xl mx-auto px-6 sm:px-10 lg:px-14">
			<livewire:basket-page />
		</div>
	</div>

	<!-- Заголовок «Вам может понравиться» с линиями по бокам -->
	<div class="pt-2 sm:pt-4">
		<div class="w-full px-6 sm:px-10">
			<div class="flex items-center gap-4 sm:gap-8">
				<span class="flex-1 h-px bg-[#c9ab8f]"></span>
				<h2 class="font-serif text-2xl sm:text-3xl text-[#473324] whitespace-nowrap text-center">
					Вам может понравиться
				</h2>
				<span class="flex-1 h-px bg-[#c9ab8f]"></span>
			</div>
		</div>
	</div>

	<livewire:random-products />

	<x-footer />
</x-app-layout>
