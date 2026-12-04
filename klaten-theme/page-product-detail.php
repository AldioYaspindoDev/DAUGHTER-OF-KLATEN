<?php
/**
 * Template for a single shop product.
 */

$products = klaten_shop_products();
$product_slug = get_query_var('klaten_product');
$product_exists = isset($products[$product_slug]);

if (!$product_exists) {
	status_header(404);
}

get_header();

if ($product_exists) {
	get_template_part('template-parts/shop/detail/product-detail');
} else {
	?>
	<main class="mx-auto w-full max-w-7xl px-6 py-16 text-center">
		<h1 class="text-[#183321]">Produk tidak ditemukan</h1>
		<a class="text-[#2E4A36] underline" href="<?php echo esc_url(home_url('/shop/')); ?>">Kembali ke Shop</a>
	</main>
	<?php
}

get_footer();
