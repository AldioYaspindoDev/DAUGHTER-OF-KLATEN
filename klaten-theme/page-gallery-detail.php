<?php
/**
 * Template for a single photo in a Gallery album.
 */

$albums = klaten_gallery_albums();
$album_slug = get_query_var('klaten_album');
$photo_slug = get_query_var('klaten_photo');
$album = isset($albums[$album_slug]) ? $albums[$album_slug] : null;
$photo_exists = $album && isset($album['photos'][$photo_slug]);

if (!$photo_exists) {
	status_header(404);
}

get_header();

if ($photo_exists) {
	get_template_part('template-parts/album/detail/gallery-detail');
} else {
	?>
	<main class="mx-auto w-full max-w-7xl px-6 py-16 text-center">
		<h1 class="text-[#183321]">Foto tidak ditemukan</h1>
		<a class="text-[#2E4A36] underline" href="<?php echo esc_url(home_url('/gallery/')); ?>">Kembali ke Gallery</a>
	</main>
	<?php
}

get_footer();
