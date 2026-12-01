<?php

/**
 * @package
 * Header template
 */
?>
<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head profile="http://gmpg.org/xfn/11">
	<meta charset="<?php bloginfo('charset'); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="shortcut icon" href="<?php bloginfo('stylesheet_directory'); ?>/images/icon.png" />
	<title><?php wp_title(''); ?><?php if (wp_title('', false)) {
										echo ' |';
									} ?> <?php bloginfo('name'); ?></title>

	<!-- TAILWIND CSS (WAJIB UNTUK DESAIN BARU ANDA) -->
	<script src="https://cdn.tailwindcss.com"></script>

	<link rel="pingback" href="<?php bloginfo('pingback_url'); ?>" />
	<?php wp_head(); ?>
</head>

<body <?php body_class('min-h-screen bg-white font-[\'Figtree\'] text-stone-900 antialiased'); ?>>
<?php wp_body_open(); ?>

	<div id="wrapper">
		<header class="border-b border-stone-200 bg-[#F4F5EE]">
		<nav class="mx-auto w-full max-w-7xl px-4 py-4 sm:px-6 lg:px-8" aria-label="Primary navigation">
			<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

				<!-- BAGIAN LOGO -->
				<div class="shrink-0">
					<div>
						<a href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php echo esc_attr(get_bloginfo('name')); ?>">
							<img class="block h-auto w-64 max-w-full sm:w-72" src="<?php echo esc_url(get_theme_file_uri('/images/logo.png')); ?>" alt="<?php echo esc_attr(get_bloginfo('name')); ?>">
						</a>
					</div>
				</div>

				<!-- BAGIAN MENU NAVIGASI -->
				<!-- Catatan: Saya menggunakan tag <a> dan <ul> agar CSS Tailwind tetap bekerja, 
         namun kita menggunakan PHP untuk memanggil menu dari WordPress -->
				<div class="min-w-0">
					<?php if (function_exists('wp_nav_menu')) {
						wp_nav_menu(array(
							'theme_location' => 'menu_1',
							'container'      => false,
							'menu_class'     => 'm-0 flex flex-wrap items-center gap-x-6 gap-y-2 p-0 text-sm font-medium text-stone-800',
							'fallback_cb'    => 'wp_page_menu',
							'link_before'    => '<span class="transition-colors hover:text-stone-500">',
							'link_after'     => '</span>'
						));
					} ?>

				</div>

			</div>
		</nav>
		</header>