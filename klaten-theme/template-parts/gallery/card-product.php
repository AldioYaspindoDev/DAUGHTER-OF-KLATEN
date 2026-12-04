<?php
// Gallery album cards use the same slug and metadata as the album detail page.
$albums = klaten_gallery_albums();
?>

<section class="w-full bg-[#F9FAF3] py-16 lg:py-24 flex justify-center">
  <div class="w-full max-w-[1280px] px-6 sm:px-10 lg:px-12 mx-auto">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">
      <?php foreach ($albums as $album_slug => $album) : ?>
        <article class="bg-white p-5 rounded-xl shadow-sm hover:shadow-md transition-shadow duration-300 flex flex-col group w-full">
          <div class="w-full aspect-[4/3] rounded-xl overflow-hidden bg-[#F3F4ED] mb-6 relative">
            <img src="<?php echo esc_url($album['image']); ?>" alt="<?php echo esc_attr($album['title']); ?>" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-500" />
          </div>
          <div class="flex flex-col flex-grow mb-6">
            <h4 class="m-0 text-[20px] font-bold text-[#333835] font-['Figtree'] leading-snug mb-2">
              <?php echo esc_html($album['title']); ?>
            </h4>
            <p class="m-0 text-base text-[#333835] font-['Figtree'] leading-relaxed">
              <?php echo esc_html($album['card_description']); ?>
            </p>
          </div>
          <div class="mt-auto">
            <a href="<?php echo esc_url(home_url('/album/' . $album_slug . '/')); ?>" class="inline-flex items-center gap-2 text-[#F59E0B] font-['Figtree'] text-base hover:text-[#d97706] transition-colors no-underline group/link">
              <span>View Album</span>
              <svg class="w-5 h-5 transition-transform duration-300 group-hover/link:translate-x-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>