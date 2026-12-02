<?php
// Material section
?>

<section class="w-full bg-[#E7E9DC] flex justify-center py-20 lg:py-28">
  <!-- Container Utama -->
  <div class="w-full max-w-[1380px] px-6 sm:px-10 lg:px-16 mx-auto">
    
    <!-- Header Section -->
    <div class="flex flex-col justify-start items-start gap-2 mb-8">
      <h1 class="m-0 w-full text-4xl sm:text-6xl font-bold text-[#2E4A36] font-['Young_Serif'] leading-tight">
        Five materials, each with its own story.
      </h1>
      <p class="m-0 w-full max-w-[576px] text-2xl text-[#5B3F2C] font-['Figtree'] leading-relaxed">
        Rooted in local wisdom, crafted without waste.
      </p>
    </div>

    <!-- Grid 5 Card Material (Responsif) -->
    <!-- 1 kolom di HP, 2 di tablet, 5 di desktop -->
    <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-8 lg:gap-6 pt-4">
      
      <!-- MATERIAL 1: Lurik -->
      <div class="flex flex-col group cursor-pointer">
        <!-- Gambar -->
        <div class="w-full h-[350px] rounded-[10px] overflow-hidden mb-4 bg-[#F4F5EE]">
          <img src="<?php echo esc_url(get_theme_file_uri('/images/kainlurik1.webp')); ?>" alt="Lurik Fabric" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
        </div>
        <!-- Teks -->
        <h3 class="text-[19px] font-normal text-[#2E4A36] font-['Young_Serif'] leading-snug m-0 group-hover:text-stone-700 transition-colors">
          Lurik
        </h3>
        <p class="mt-2 text-[14.1px] text-[#241C16] font-['Figtree'] leading-relaxed m-0">
          Kain tenun bergaris khas Klaten yang dipintal dengan ritme alat tenun bukan mesin.
        </p>
      </div>

      <!-- MATERIAL 2: Ikat -->
      <div class="flex flex-col group cursor-pointer">
        <div class="w-full h-[350px] rounded-[10px] overflow-hidden mb-4 bg-[#F4F5EE]">
          <img src="<?php echo esc_url(get_theme_file_uri('/images/ikatbenang.webp')); ?>" alt="Ikat Fabric" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
        </div>
        <h3 class="text-[19px] font-normal text-[#2E4A36] font-['Young_Serif'] leading-snug m-0 group-hover:text-stone-700 transition-colors">
          Ikat
        </h3>
        <p class="mt-2 text-[14.1px] text-[#241C16] font-['Figtree'] leading-relaxed m-0">
          Benang yang diikat dan dicelup sebelum ditenun menjadi motif yang hidup dan kaya karakter.
        </p>
      </div>

      <!-- MATERIAL 3: Perca -->
      <div class="flex flex-col group cursor-pointer">
        <div class="w-full h-[350px] rounded-[10px] overflow-hidden mb-4 bg-[#F4F5EE]">
          <img src="<?php echo esc_url(get_theme_file_uri('/images/kainperca.webp')); ?>" alt="Perca Fabric" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
        </div>
        <h3 class="text-[19px] font-normal text-[#2E4A36] font-['Young_Serif'] leading-snug m-0 group-hover:text-stone-700 transition-colors">
          Perca
        </h3>
        <p class="mt-2 text-[14.1px] text-[#241C16] font-['Figtree'] leading-relaxed m-0">
          Potongan sisa kain tenun yang diolah kembali menjadi ornamen bermakna dan fungsional.
        </p>
      </div>

      <!-- MATERIAL 4: Awul -->
      <div class="flex flex-col group cursor-pointer">
        <div class="w-full h-[350px] rounded-[10px] overflow-hidden mb-4 bg-[#F4F5EE]">
          <img src="<?php echo esc_url(get_theme_file_uri('/images/awul.webp')); ?>" alt="Awul Material" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
        </div>
        <h3 class="text-[19px] font-normal text-[#2E4A36] font-['Young_Serif'] leading-snug m-0 group-hover:text-stone-700 transition-colors">
          Awul
        </h3>
        <p class="mt-2 text-[14.1px] text-[#241C16] font-['Figtree'] leading-relaxed m-0">
          Bahan daur ulang dari sisa produksi tekstil yang dipintal ulang menjadi lembaran kokoh.
        </p>
      </div>

      <!-- MATERIAL 5: Coconut Fibre -->
      <div class="flex flex-col group cursor-pointer">
        <div class="w-full h-[350px] rounded-[10px] overflow-hidden mb-4 bg-[#F4F5EE]">
          <img src="<?php echo esc_url(get_theme_file_uri('/images/coconutfibre.webp')); ?>" alt="Coconut Fibre" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
        </div>
        <h3 class="text-[19px] font-normal text-[#2E4A36] font-['Young_Serif'] leading-snug m-0 group-hover:text-stone-700 transition-colors">
          Coconut fibre
        </h3>
        <p class="mt-2 text-[14.1px] text-[#241C16] font-['Figtree'] leading-relaxed m-0">
          Serat kelapa alami untuk tas yang berstruktur kokoh, tahan cuaca, dan bertekstur hangat.
        </p>
      </div>

    </div>
  </div>
</section>