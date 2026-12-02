<?php
/**
 * Product card template part.
 * Expects the current WordPress product loop, or a product_id in template-part args.
 */
$product_id = isset($args['product_id']) ? absint($args['product_id']) : get_the_ID();
$product_post = get_post($product_id);

if (!$product_post) {
    return;
}

$product_object = function_exists('wc_get_product') ? wc_get_product($product_id) : false;
?>
<article class="group overflow-hidden rounded-2xl border border-stone-200 bg-white transition-shadow hover:shadow-lg">
	<a class="block text-stone-900 no-underline" href="<?php echo esc_url(get_permalink($product_id)); ?>">
		<?php if (has_post_thumbnail($product_id)) : ?>
			<?php echo get_the_post_thumbnail($product_id, 'large', array('class' => 'aspect-[4/5] h-auto w-full object-cover transition-transform duration-300 group-hover:scale-[1.02]')); ?>
		<?php else : ?>
			<!-- Ganti placeholder ini dengan foto produk saat gambar sudah tersedia. -->
			<div class="flex aspect-[4/5] w-full items-center justify-center bg-stone-100 text-sm text-stone-500">Product image coming soon</div>
		<?php endif; ?>
		<div class="space-y-2 p-4">
			<h3 class="m-0 text-lg font-semibold text-stone-900 group-hover:text-stone-600"><?php echo esc_html(get_the_title($product_id)); ?></h3>
			<?php if ($product_object) : ?>
				<div class="text-sm font-medium text-stone-700"><?php echo wp_kses_post($product_object->get_price_html()); ?></div>
			<?php endif; ?>
		</div>
	</a>
</article>
