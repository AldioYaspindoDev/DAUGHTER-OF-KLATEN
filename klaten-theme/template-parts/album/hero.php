<?php
// Album hero and breadcrumb.
$albums = klaten_gallery_albums();
$album_slug = get_query_var('klaten_album');
$album = isset($albums[$album_slug]) ? $albums[$album_slug] : null;
$album_title = $album ? $album['title'] : 'Gallery Albums';
$album_category = $album ? $album['category'] : 'Gallery';
$album_description = $album ? $album['description'] : 'Choose an album from the Gallery to explore its photographs and stories.';
?>

<section class="w-full bg-white flex justify-center">
  <div class="w-full max-w-[1280px] px-6 sm:px-10 lg:px-8 py-16 lg:py-20 mx-auto flex flex-col justify-start items-start gap-8">
    
    <!-- Breadcrumb (Navigasi) -->
    <nav class="flex items-center gap-2 text-[#333835] font-['Figtree'] text-base">
      <!-- Ikon Galeri (Menggantikan kotak hitam 16x16) -->
      <a href="<?php echo esc_url(home_url('/gallery/')); ?>" class="flex items-center gap-1.5 hover:text-[#F59E0B] transition-colors no-underline">
        <span>Gallery</span>
      </a>
      
      <span class="text-gray-400">/</span>
      
      <span class="text-[#333835] font-medium"><?php echo esc_html($album_title); ?></span>
    </nav>

    <!-- Konten Utama (Judul & Deskripsi) -->
    <div class="flex flex-col justify-start items-start gap-4 w-full">
      <!-- Judul Atas (Kategori) -->
      <h2 class="m-0 text-2xl sm:text-3xl lg:text-[36px] font-semibold text-[#333835] font-['Figtree'] uppercase leading-snug tracking-[1.6px]">
        CATEGORY . <?php echo esc_html($album_category); ?>
      </h2>
      
      <!-- Sub-judul -->
      <h4 class="m-0 text-lg sm:text-xl lg:text-[20px] font-normal text-[#333835] font-['Figtree'] leading-relaxed">
        <?php echo esc_html($album_title); ?>
      </h4>
      
      <!-- Deskripsi -->
      <p class="m-0 max-w-[672px] text-base sm:text-lg lg:text-[20px] text-[#333835] font-['Figtree'] leading-relaxed">
        <?php echo esc_html($album_description); ?>
      </p>
    </div>

  </div>
</section>