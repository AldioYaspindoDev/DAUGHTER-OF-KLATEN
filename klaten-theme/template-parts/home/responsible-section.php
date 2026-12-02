<?php
/**
 * Our Responible section.
 */
?>
<section class="w-full bg-[#F4F5EE] flex justify-center py-20 lg:py-28">
  <div class="w-full max-w-[1380px] px-6 sm:px-10 lg:px-16 flex flex-col justify-start items-start">
    
    <!-- Container Teks (Dibatasi lebarnya agar rapi dan mudah dibaca) -->
    <div class="w-full max-w-[872px] flex flex-col justify-start items-start gap-7">
      
      <!-- Judul -->
      <div class="w-full flex flex-col justify-start items-start">
        <h1 class="m-0 w-full text-3xl sm:text-6xl font-bold text-[#2E4A36] font-['Young_Serif'] leading-tight lg:leading-[1.3]">
          Responsible creation to craft<br class="hidden sm:block"/> every meaningful<br class="hidden sm:block"/> opportunity.
        </h1>
      </div>
      
      <!-- Paragraf -->
      <div class="w-full max-w-[576px] pb-1 flex flex-col justify-start items-start">
        <p class="m-0 w-full text-base sm:text-lg font-normal text-stone-900 font-['Figtree'] leading-8">
          Every piece begins with hand-woven material from where it is made, and with the women who weave it. We work with women's groups and women entrepreneurs, and reinvest our success back into the community, so more women can choose their own path.
        </p>
      </div>
      
      <!-- Tombol/Link -->
      <a href="<?php echo esc_url(home_url('/our-story/')); ?>" class="pb-0.5 border-b border-stone-500 inline-flex justify-start items-start hover:border-neutral-700 transition-all no-underline group mt-2">
        <span class="text-neutral-700 text-base font-semibold font-['Figtree'] leading-7 group-hover:text-black">
          Our story
        </span>
      </a>
      
    </div>
    
  </div>
</section>