<?php
// Dynamic product detail template.
$products = klaten_shop_products();
$product_slug = get_query_var('klaten_product');
$product = isset($products[$product_slug]) ? $products[$product_slug] : null;

if (!$product) {
	return;
}
?>

<section class="w-full bg-white flex justify-center py-12 lg:py-20">
	<div class="w-full max-w-[1152px] px-6 sm:px-10 lg:px-8 mx-auto flex flex-col items-start gap-8">
		<nav class="w-full flex items-center flex-wrap gap-2 text-[#424842] font-['Figtree'] text-xs font-semibold tracking-wide uppercase" aria-label="Breadcrumb">
			<a href="<?php echo esc_url(home_url('/shop/')); ?>" class="hover:text-[#2E4A36] transition-colors no-underline">Shop</a>
			<span class="text-gray-400" aria-hidden="true">/</span>
			<a href="<?php echo esc_url(home_url('/shop/')); ?>" class="hover:text-[#2E4A36] transition-colors no-underline"><?php echo esc_html($product['category']); ?></a>
			<span class="text-gray-400" aria-hidden="true">/</span>
			<span class="text-[#1A1C18]" aria-current="page"><?php echo esc_html($product['title']); ?></span>
		</nav>

		<div class="w-full flex flex-col lg:flex-row justify-between items-start gap-10 lg:gap-16">
			<div class="w-full lg:w-3/5 flex flex-col gap-4">
				<div class="w-full aspect-[4/3] bg-[#F3F4ED] rounded-[32px] overflow-hidden border border-[#C2C8C0]/40">
					<img id="product-main-image" src="<?php echo esc_url($product['images'][0]); ?>" alt="<?php echo esc_attr($product['title']); ?>" class="w-full h-full object-cover" />
				</div>
				<div class="flex items-center gap-3 overflow-x-auto pb-2">
					<?php foreach ($product['images'] as $image_index => $image_url) : ?>
						<a href="<?php echo esc_url($image_url); ?>" target="_blank" rel="noopener noreferrer" class="block w-20 h-20 sm:w-24 sm:h-24 shrink-0 bg-[#F3F4ED] rounded-lg overflow-hidden border border-[#C2C8C0]/40" aria-label="Open product photo <?php echo esc_attr($image_index + 1); ?>">
							<img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr($product['title'] . ' photo ' . ($image_index + 1)); ?>" class="w-full h-full object-cover" loading="lazy" />
						</a>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="w-full lg:w-2/5 flex flex-col justify-start items-start lg:pt-4">
				<span class="text-[#424842] font-['Figtree'] text-xs font-semibold tracking-wide uppercase mb-2"><?php echo esc_html($product['category']); ?></span>
				<h1 class="text-4xl sm:text-[40px] font-normal text-[#183321] font-['Young_Serif'] leading-tight uppercase mb-6 m-0"><?php echo esc_html($product['title']); ?></h1>
				<hr class="w-full border-t border-[#C2C8C0]/50 mb-8" />
				<div class="flex flex-col gap-4 text-[#1A1C18] font-['Figtree'] text-lg leading-relaxed mb-10 w-full">
					<?php foreach ($product['dimensions'] as $dimension) : ?>
						<p class="m-0"><?php echo esc_html($dimension); ?></p>
					<?php endforeach; ?>
					<p class="m-0"><?php echo esc_html($product['price']); ?></p>
				</div>
				<a href="<?php echo esc_url(home_url('/gallery/')); ?>" class="inline-flex items-center justify-center gap-3 bg-[#2E4A36] hover:bg-[#1f3324] text-white font-['Figtree'] text-sm font-semibold tracking-wide px-7 py-3.5 rounded-full transition-colors no-underline w-full sm:w-auto">
					<span>For more pictures please go to Gallery</span><span aria-hidden="true">→</span>
				</a>
			</div>
		</div>
	</div>
</section>
