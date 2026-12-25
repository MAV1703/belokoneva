<x-app-layout>
	<x-slot:title>
		{{ $title }}
	</x-slot>

	<x-hero />

	<livewire:category-carousel />

	<!-- Заголовок «Популярные товары» с линиями по бокам -->
	<div class="bg-[#e6d1be] pt-2 sm:pt-4">
		<div class="w-full px-6 sm:px-10">
			<div class="flex items-center gap-4 sm:gap-8">
				<span class="flex-1 h-px bg-[#c9ab8f]"></span>
				<h2 class="font-serif text-2xl sm:text-3xl text-[#473324] whitespace-nowrap text-center">
					Популярные товары
				</h2>
				<span class="flex-1 h-px bg-[#c9ab8f]"></span>
			</div>
		</div>
	</div>

	<livewire:popular-products />

	<!-- О мастере -->
	<section class="w-[92%] sm:w-[90%] mx-auto my-8 sm:my-10 rounded-3xl border border-[#dbc9bb] overflow-hidden flex flex-col lg:flex-row bg-[#ecd8c4]">
		<div class="flex-1 px-5 sm:px-10 lg:pl-14 lg:pr-10 py-10 sm:py-16">
			<div class="max-w-2xl">
				<h2 class="font-serif text-3xl sm:text-5xl text-[#473324]">
					О мастере
				</h2>
				<p class="mt-5 text-[#473324] leading-relaxed">
					Привет! Меня зовут Анна, я создаю подарки ручной работы с любовью и вниманием к деталям. В каждом изделии — тепло, эстетика и забота. Буду рада, если мои работы порадуют вас и станут частью важного момента.
				</p>
				<div class="mt-8 flex items-center gap-4">
					<span class="flex-1 h-px bg-[#c9ab8f]"></span>
					<img
						src="{{ asset('images/spring1.png') }}"
						alt=""
						loading="lazy"
						class="h-10 sm:h-14 w-auto object-contain"
					>
					<span class="flex-1 h-px bg-[#c9ab8f]"></span>
				</div>
			</div>
		</div>
		<div class="flex-1 lg:w-[42%] min-h-[260px] sm:min-h-[320px] lg:min-h-0">
			<img
				src="{{ asset('images/ann2.jpeg') }}"
				alt="Анна Белоконева"
				loading="lazy"
				class="w-full h-full object-cover [-webkit-mask-image:linear-gradient(to_left,black_55%,transparent_98%)] [mask-image:linear-gradient(to_left,black_55%,transparent_98%)]"
			>
		</div>
	</section>

	<livewire:product-edit-modal />

	<x-footer />
</x-app-layout>
