<?php
// Album photo grid.
$albums = klaten_gallery_albums();
$album_slug = get_query_var('klaten_album');
$album = isset($albums[$album_slug]) ? $albums[$album_slug] : null;

if (!$album || empty($album['photos'])) {
	return;
}

// Hitung total foto di dalam album ini
$total_photos = count($album['photos']);
?>

<section class="w-full bg-[#F9FAF3] py-12 lg:py-16">
	<div class="mx-auto w-full max-w-[1280px] px-6 sm:px-10 lg:px-12">
		
		<!-- Grid Container -->
		<div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
			<?php foreach ($album['photos'] as $photo_slug => $photo_data) : ?>
				
				<!-- CARD ALBUM -->
				<article class="bg-white p-4 rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col group w-full">
					
					<!-- Bagian Gambar -->
					<div class="w-full aspect-[4/3] rounded-xl overflow-hidden bg-[#F3F4ED] mb-5 relative">
						<img 
							src="<?php echo esc_url(get_theme_file_uri('/images/' . $photo_data['file'])); ?>" 
							alt="<?php echo esc_attr($album['title'] . ' - ' . $photo_data['title']); ?>" 
							class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500" 
							loading="lazy" 
						/>
						
						<div class="absolute top-3 right-3 bg-white/90 backdrop-blur-md px-3 py-1 rounded-full shadow-sm">
							<span class="text-[#333835] font-['Figtree'] text-sm font-medium">
								<?php echo esc_html($total_photos); ?> Photos
							</span>
						</div>
					</div>

					<!-- Konten Teks -->
					<div class="flex flex-col flex-grow px-1 mb-4">
						<h4 class="m-0 text-[20px] font-bold text-[#333835] font-['Figtree'] leading-snug mb-2">
							<?php echo esc_html($album['title']); ?>
						</h4>
						<p class="m-0 text-base text-[#333835] font-['Figtree'] leading-relaxed">
							<?php echo esc_html($photo_data['title']); ?>
						</p>
					</div>

					<!-- Tombol Link (View Photos) - Selalu di bawah -->
					<div class="mt-auto px-1 pb-1">
						<a href="<?php echo esc_url(home_url('/album/' . $album_slug . '/' . $photo_slug . '/')); ?>" class="inline-flex items-center gap-2 text-[#F59E0B] font-['Figtree'] text-base hover:text-[#d97706] transition-colors no-underline group/link">
							<span>View Photos</span>
							<svg class="w-5 h-5 transition-transform duration-300 group-hover/link:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
								<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path>
							</svg>
						</a>
					</div>

				</article>

			<?php endforeach; ?>
		</div>

	</div>
</section>