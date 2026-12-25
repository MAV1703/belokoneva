@props([
    'buttonText' => 'Перейти в каталог →',
    'buttonHref' => '/catalog',
])

<section
	class="relative w-full min-h-[400px] sm:min-h-[540px] lg:min-h-[620px] bg-cover bg-[20%_top] sm:bg-[center_top_-20px] bg-no-repeat flex items-end sm:items-center pb-6 sm:pb-0"
	style="background-image: url('{{ asset('images/hero2bg.jpeg') }}');"
>
	<div class="max-w-7xl mx-auto w-full px-5 sm:px-10 lg:px-14">
		<div class="max-w-lg ml-auto text-left">
			<h1 class="hidden sm:block font-serif text-5xl text-[#473324] leading-tight">
				Подарки<br> ручной работы<br> на любой повод
			</h1>
			<p class="font-vibes text-2xl sm:text-3xl text-[#473324] mt-4 sm:mt-6 inline-block max-sm:bg-[#fdf9f6]/65 max-sm:backdrop-blur-[2px] max-sm:rounded-2xl max-sm:px-5 max-sm:py-3 max-sm:shadow-sm max-sm:[text-shadow:0_1px_2px_rgba(253,249,246,0.9)]">
				Меня зовут Анна, <br>я создаю для вас подарки с душой
			</p>
			<a href="{{ $buttonHref }}" class="inline-block mt-4 sm:mt-6 px-6 sm:px-7 py-3 rounded-lg bg-[#c28778] text-white text-sm sm:text-base hover:bg-[#c59283] transition">
				{{ $buttonText }}
			</a>
		</div>
	</div>
</section>
