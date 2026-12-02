<?php 

?>

<section class="story-hero w-full bg-[#F4F5EE] px-6 pt-6 pb-12 sm:px-6 sm:pt-6 lg:px-8">
  <div class="mx-auto grid w-full max-w-7xl grid-cols-1 items-center gap-8 sm:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)] sm:gap-10">
    <div class="flex flex-col items-start gap-3">

      <h1 class="story-hero__title font-['Young_Serif'] font-bold text-[#2E4A36]">
        Our story
      </h1>

      <p class="story-hero__description max-w-xl pt-1 font-['Figtree'] font-light text-stone-900/90">
        Quietly rooted in Javanese handloom heritage, we partner with women artisans to weave traditional lurik and ikat into thoughtful, enduring companions for everyday life.
      </p>
    </div>

    <figure class="w-full rounded-xl bg-[#E8EBDD] p-1">
      <div class="aspect-[4/3] w-full overflow-hidden rounded-lg">
        <img
          src="<?php echo esc_url(get_theme_file_uri('/images/ikatbenang.webp')); ?>"
          alt="Hand weaving fabric on a traditional loom"
          class="h-full w-full object-cover"
        />
      </div>
      <figcaption class="story-hero__caption mt-1 px-2 pb-1 text-right font-['Figtree'] text-stone-700">
        Traditional handloom weaving in Klaten
      </figcaption>
    </figure>
  </div>
</section>
