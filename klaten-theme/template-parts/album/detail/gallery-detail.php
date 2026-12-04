<?php
// Dynamic detail page for one photo in an album.
$albums = klaten_gallery_albums();
$album_slug = get_query_var('klaten_album');
$photo_slug = get_query_var('klaten_photo');
$album = isset($albums[$album_slug]) ? $albums[$album_slug] : null;
$photo = ($album && isset($album['photos'][$photo_slug])) ? $album['photos'][$photo_slug] : null;

if (!$album || !$photo) {
	return;
}
$album_url = home_url('/album/' . $album_slug . '/');
?>

<section class="w-full bg-[#F9FAF3] py-12 lg:py-20">
	<div class="mx-auto flex w-full max-w-[1280px] flex-col gap-8 px-6 sm:px-10 lg:px-12">
		<nav class="flex flex-wrap items-center gap-2 text-[#333835] font-['Figtree'] text-sm sm:text-base" aria-label="Breadcrumb">
			<a class="no-underline transition-colors hover:text-[#F59E0B]" href="<?php echo esc_url(home_url('/gallery/')); ?>">Gallery</a>
			<span class="text-gray-400" aria-hidden="true">/</span>
			<a class="no-underline transition-colors hover:text-[#F59E0B]" href="<?php echo esc_url($album_url); ?>"><?php echo esc_html($album['title']); ?></a>
			<span class="text-gray-400" aria-hidden="true">/</span>
			<span class="font-semibold text-[#183321]" aria-current="page"><?php echo esc_html($photo['title']); ?></span>
		</nav>

		<header class="border-b border-gray-200 pb-6">
			<p class="mb-2 text-sm font-semibold uppercase tracking-wide text-[#718071]"><?php echo esc_html($album['category']); ?></p>
			<h1 class="m-0 text-[#183321] font-['Young_Serif']"><?php echo esc_html($photo['title']); ?></h1>
			<p class="mt-3 text-[#424842]"><?php echo esc_html($album['title']); ?></p>
		</header>

		<figure class="m-0 overflow-hidden rounded-xl bg-white shadow-sm">
			<img
				src="<?php echo esc_url(get_theme_file_uri('/images/' . $photo['file'])); ?>"
				alt="<?php echo esc_attr($photo['title'] . ' — ' . $album['title']); ?>"
				class="mx-auto block max-h-[75vh] w-full object-contain"
			/>
		</figure>

		<a class="inline-flex w-fit items-center gap-2 text-[#2E4A36] underline underline-offset-4" href="<?php echo esc_url($album_url); ?>">
			<span aria-hidden="true">←</span> Kembali ke album <?php echo esc_html($album['title']); ?>
		</a>
	</div>
</section>
