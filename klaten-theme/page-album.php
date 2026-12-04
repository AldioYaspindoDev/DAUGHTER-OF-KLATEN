<?php
/**
 * Template for individual Gallery albums.
 */

$albums = klaten_gallery_albums();
$album_slug = get_query_var('klaten_album');
$album_exists = isset($albums[$album_slug]);

if (!$album_exists) {
	status_header(404);
}

get_header();

if ($album_exists) {
	get_template_part('template-parts/album/hero');
	get_template_part('template-parts/album/gallery');
} else {
	?>
	<main class="mx-auto w-full max-w-7xl px-6 py-16 text-center">
		<h1 class="text-[#183321]">Album tidak ditemukan</h1>
		<a class="text-[#2E4A36] underline" href="<?php echo esc_url(home_url('/gallery/')); ?>">Kembali ke Gallery</a>
	</main>
	<?php
}

get_footer();