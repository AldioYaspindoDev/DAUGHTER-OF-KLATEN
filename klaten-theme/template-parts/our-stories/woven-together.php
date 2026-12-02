<?php 

?>

<section class="woven-section w-full bg-[#F4F5EE] px-5 py-12 sm:px-8 sm:py-16">
  <div class="mx-auto w-full max-w-7xl">
    <div class="mb-10 max-w-2xl">
      <h1 class="woven-section__title font-['Young_Serif'] font-bold text-[#2E4A36]">
        Woven together with our artisan partners
      </h1>
      <p class="woven-section__intro mt-3 max-w-xl font-['Figtree'] text-stone-700">
        Real craft is always rooted in human hands. We proudly collaborate with gifted craftswomen
        and sewing cooperatives who bring care, skill, and heart to every single seam.
      </p>
    </div>

    <div class="grid grid-cols-1 gap-10 md:grid-cols-2 md:gap-12">
      <article>
        <figure class="relative m-0 aspect-[4/5] overflow-hidden rounded-t-[6rem] rounded-b-xl bg-[#E7EADD]">
          <span class="woven-section__badge absolute bottom-4 left-4 rounded-full bg-[#F4F5EE] px-3 py-1 font-['Figtree'] font-semibold text-[#2E4A36]">
            Ubud, Bali
          </span>
        </figure>

        <div class="mt-5 space-y-2 px-1">
          <p class="woven-section__eyebrow font-['Figtree'] font-semibold uppercase tracking-widest text-[#9A6845]">
            Master seamstress partner
          </p>
          <h3 class="woven-section__partner-title font-['Young_Serif'] font-bold text-[#2E4A36]">
            Ni Wayan Lilir, Ubud, Bali
          </h3>
          <p class="woven-section__description font-['Figtree'] leading-relaxed text-stone-700">
            Master seamstress and long-standing partner in Ubud, translating traditional Javanese hand-woven cloth into structured, everyday bags and functional pieces with quiet precision.
          </p>
        </div>
      </article>

      <article>
        <figure class="relative m-0 aspect-[4/5] overflow-hidden rounded-t-[6rem] rounded-b-xl bg-[#E7EADD]">
          <img
            src="<?php echo esc_url(get_theme_file_uri('/images/handbehind.png')); ?>"
            alt="Women artisans sewing woven fabric in their workshop"
            class="h-full w-full object-cover object-center"
          />
          <span class="woven-section__badge absolute bottom-4 left-4 rounded-full bg-[#F4F5EE] px-3 py-1 font-['Figtree'] font-semibold text-[#2E4A36]">
            Denpasar, Bali
          </span>
        </figure>

        <div class="mt-5 space-y-2 px-1">
          <p class="woven-section__eyebrow font-['Figtree'] font-semibold uppercase tracking-widest text-[#9A6845]">
            Women's sewing collective
          </p>
          <h3 class="woven-section__partner-title font-['Young_Serif'] font-bold text-[#2E4A36]">
            Dorkas Sewing Group, Denpasar, Bali
          </h3>
          <p class="woven-section__description font-['Figtree'] leading-relaxed text-stone-700">
            A dedicated collective of women entrepreneurs in Denpasar who bring craftsmanship, care, and collaborative spirit to every pouch, scarf, and upcycled creation.
          </p>
        </div>
      </article>
    </div>
  </div>
</section>
