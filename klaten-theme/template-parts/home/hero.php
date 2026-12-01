<?php
/**
 * Homepage hero section.
 */
?>
<section class="relative flex min-h-[calc(100vh-80px)] w-full items-center justify-start overflow-hidden bg-stone-900">
	<img
		src="<?php echo esc_url(get_theme_file_uri('/images/herosection1.png')); ?>"
		alt="Woven by women in Klaten"
		class="absolute inset-0 h-full w-full object-cover object-center"
	/>
	<div class="absolute inset-0 bg-black/40" aria-hidden="true"></div>

	<div class="relative z-10 mx-auto w-full max-w-[1380px] px-6 py-20 sm:px-10 lg:px-16">
		<div class="flex max-w-3xl flex-col items-start justify-start gap-6">
			<h1 class="home-hero-title m-0 text-4xl font-bold leading-tight text-[#F4F5EE] sm:text-6xl lg:text-8xl lg:leading-[1.1] font-['Young_Serif']">
				Woven by women in Klaten, made for your everyday.
			</h1>

			<p class="m-0 w-full max-w-[512px] text-2xl font-normal leading-8 text-stone-100 font-['Figtree']">
				Bags, pouches, and home pieces made from hand-woven lurik and ikat, bought straight from the people who weave them.
			</p>

			<div class="flex flex-wrap items-center justify-start gap-7 pt-6">
				<a href="<?php echo esc_url(home_url('/shop/')); ?>" class="flex min-h-12 items-center justify-center rounded-full bg-[#F4F5EE] px-7 py-3.5 text-stone-900 no-underline shadow-lg transition-colors hover:bg-stone-200">
					<span class="text-center text-base font-semibold leading-7 font-['Figtree']">Shop the collection</span>
				</a>
				<a href="<?php echo esc_url(home_url('/our-story/')); ?>" class="group inline-flex items-start border-b border-white/50 pb-1 text-white no-underline transition-colors hover:border-white">
					<span class="text-base font-semibold leading-7 font-['Figtree'] transition-colors group-hover:text-stone-200">Read our story</span>
				</a>
			</div>
		</div>
	</div>
</section>
