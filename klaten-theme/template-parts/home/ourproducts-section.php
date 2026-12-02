<?php
/**
 * Product collections are WordPress post categories.
 * Update each slug below to match the corresponding category on the hosted site.
 */
$collections = array(
	array(
		'name' => 'Meeting Lurik and Ikat',
		'slug' => 'meeting-lurik-and-ikat',
		'fallback' => 'Nindya yoga bag & mat, Shanti bag, Dian bag, Nur bag, Fitria bag',
		'fallback_image' => '/images/herosection1.png',
		'featured' => true,
	),
	array(
		'name' => 'Awul',
		'slug' => 'awul',
		'fallback' => 'Lurik, Ikat & recycled awul — Soft storage, pouches, Lestari bag',
		'fallback_image' => '/images/herosection1.png',
	),
	array(
		'name' => 'Fashion Accessories',
		'slug' => 'fashion-accessories',
		'fallback' => 'Scarf with pocket, Square scarf in breathable cotton',
		'fallback_image' => '/images/herosection1.png',
	),
	array(
		'name' => 'Coconut fibre',
		'slug' => 'coconut-fibre',
		'fallback' => 'Lurik, Ikat & coconut fibre — Sturdy structured handbags',
		'fallback_image' => '/images/herosection1.png',
	),
	array(
		'name' => 'Perca',
		'slug' => 'perca',
		'fallback' => 'Lurik, Ikat & recycled perca — Single Frame Quote, Pillow case',
		'fallback_image' => '/images/herosection1.png',
	),
);

foreach ($collections as &$collection) {
	$collection['term'] = get_category_by_slug($collection['slug']);
	$collection['posts'] = $collection['term'] ? get_posts(array(
		'category' => (int) $collection['term']->term_id,
		'post_status' => 'publish',
		'post_type' => 'post',
		'numberposts' => $collection['featured'] ?? false ? 5 : 1,
		'orderby' => 'date',
		'order' => 'DESC',
	)) : array();
	$collection['url'] = $collection['term'] ? get_category_link($collection['term']->term_id) : home_url('/shop/');
	$collection['summary'] = $collection['posts']
		? implode(', ', array_map(static function ($product) {
			return get_the_title($product);
		}, array_slice($collection['posts'], 0, 5)))
		: $collection['fallback'];
}
unset($collection);

$featured_collection = $collections[0];
$small_collections = array_slice($collections, 1);
?>
<section class="flex w-full justify-center bg-[#F4F5EE] py-16 lg:py-24" aria-labelledby="our-collection-title">
	<div class="mx-auto w-full max-w-[1380px] px-6 sm:px-10 lg:px-16">
		<header class="mb-12 flex flex-col items-start">
			<h1 id="our-collection-title" class="m-0 text-4xl font-bold leading-tight text-[#2E4A36] sm:text-6xl">Our collection</h1>
			<p class="m-0 mt-4 text- text-[#5B3F2C] font-['Figtree']">Honoring traditional looms through everyday function.</p>
		</header>

		<div class="mb-12 grid grid-cols-1 gap-8 lg:grid-cols-12 lg:gap-12">
			<article class="group flex flex-col lg:col-span-5">
				<a class="block aspect-[4/5.5] overflow-hidden rounded-xl bg-[#E7E9DC]" href="<?php echo esc_url($featured_collection['url']); ?>" aria-label="View <?php echo esc_attr($featured_collection['name']); ?> collection">
					<?php if (!empty($featured_collection['posts']) && has_post_thumbnail($featured_collection['posts'][0]->ID)) : ?>
						<?php echo get_the_post_thumbnail($featured_collection['posts'][0]->ID, 'large', array('class' => 'h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]')); ?>
					<?php else : ?>
						<img class="h-full w-full object-cover object-[68%_center] transition-transform duration-300 group-hover:scale-[1.02]" src="<?php echo esc_url(get_theme_file_uri($featured_collection['fallback_image'])); ?>" alt="<?php echo esc_attr($featured_collection['name']); ?> — handwoven by Klaten artisans" loading="lazy" />
					<?php endif; ?>
				</a>
				<h3 class="m-0 mt-4 text-[22px] font-normal leading-tight text-[#2E4A36] transition-colors group-hover:text-stone-600 font-['Young_Serif']"><a class="text-inherit no-underline" href="<?php echo esc_url($featured_collection['url']); ?>"><?php echo esc_html($featured_collection['name']); ?></a></h3>
				<p class="m-0 mt-2 text-[14.4px] leading-relaxed text-[#5B3F2C] font-['Figtree']"><?php echo esc_html($featured_collection['summary']); ?></p>
			</article>

			<div class="grid grid-cols-1 gap-x-6 gap-y-10 sm:grid-cols-2 lg:col-span-7">
				<?php foreach ($small_collections as $collection) : ?>
					<article class="group flex flex-col">
						<a class="block aspect-[4/3] overflow-hidden rounded-xl bg-[#E7E9DC]" href="<?php echo esc_url($collection['url']); ?>" aria-label="View <?php echo esc_attr($collection['name']); ?> collection">
							<?php if (!empty($collection['posts']) && has_post_thumbnail($collection['posts'][0]->ID)) : ?>
								<?php echo get_the_post_thumbnail($collection['posts'][0]->ID, 'large', array('class' => 'h-full w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]')); ?>
							<?php else : ?>
								<img class="h-full w-full object-cover object-[68%_center] transition-transform duration-300 group-hover:scale-[1.02]" src="<?php echo esc_url(get_theme_file_uri($collection['fallback_image'])); ?>" alt="<?php echo esc_attr($collection['name']); ?> — handwoven by Klaten artisans" loading="lazy" />
							<?php endif; ?>
						</a>
						<h3 class="m-0 mt-3 text-xl font-normal text-[#2E4A36] transition-colors group-hover:text-stone-600 font-['Young_Serif']"><a class="text-inherit no-underline" href="<?php echo esc_url($collection['url']); ?>"><?php echo esc_html($collection['name']); ?></a></h3>
						<p class="m-0 mt-1 text-sm leading-snug text-[#5B3F2C] font-['Figtree']"><?php echo esc_html($collection['summary']); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>

		<div class="flex justify-start">
			<a href="<?php echo esc_url(home_url('/shop/')); ?>" class="inline-flex items-center justify-center rounded-full border border-[#2E4A36] px-8 py-3.5 text-base font-semibold text-[#2E4A36] no-underline transition-colors duration-300 hover:bg-[#2E4A36] hover:text-white font-['Figtree']">View all products</a>
		</div>
	</div>
</section>