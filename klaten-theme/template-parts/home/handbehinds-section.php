<?php
// The hind behind daughter of klaten
?>
<section class="w-full bg-[#F4F5EE] flex justify-center py-16 lg:py-28 overflow-hidden">
  <!-- Container Utama -->
  <div class="w-full max-w-[1380px] px-6 sm:px-10 lg:px-24 mx-auto">
    
    <!-- Grid 2 Kolom (Kiri: Gambar, Kanan: Teks) -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
      
      <!-- KOLOM KIRI: Gambar Melengkung (Arch) -->
      <!-- 
        rounded-t-full membuat lengkungan sempurna di bagian atas.
        Ganti div placeholder abu-abu ini dengan tag <img> asli Anda.
      -->
      <div class="relative w-full max-w-[450px] mx-auto lg:mx-0 aspect-[3/4] bg-[#D9D9D9] rounded-t-full overflow-hidden">
        <!-- Ganti URL ini dengan gambar penenun asli -->
        <img src="<?php echo esc_url(get_theme_file_uri('/images/handbehind.png')); ?>" 
             alt="Artisan Klaten" 
             class="w-full h-full object-cover object-center" />
      </div>

      <!-- KOLOM KANAN: Teks & Konten -->
      <div class="flex flex-col justify-start items-start gap-6 lg:pl-8">
        
        <!-- Judul -->
        <h1 class="m-0 text-4xl sm:text-6xl font-bold text-[#2E4A36] font-['Young_Serif'] leading-[1.15]">
          The hands behind each piece.
        </h1>

        <!-- Kutipan (Quote) dengan Garis Kiri -->
        <div class="border-l-2 border-[#9A7352] pl-5 py-1 my-2 max-w-[512px]">
          <p class="m-0 text-[18.4px] text-[#5B3F2C] font-['Figtree'] italic leading-relaxed">
            "Weaving lurik teaches patience. Every shuttle passed is a prayer for my family and an act of self-reliance."
          </p>
        </div>

        <!-- Paragraf Penjelasan -->
        <div class="w-full max-w-[576px]">
          <p class="m-0 text-base text-[#241C16] font-['Figtree'] leading-relaxed">
            In Klaten, weaving is an intergenerational rhythm. We partner directly with women weavers and home micro-entrepreneurs who run their looms in home workshops. By trading directly without intermediary markups, artisans retain fair compensation, pride of ownership, and independent control of their craft schedules.
          </p>
        </div>

        <!-- Teks Kecil (Credit Komunitas) -->
        <div class="w-full max-w-[576px] mt-2">
          <p class="m-0 text-sm text-[#5B3F2C] font-['Figtree'] leading-relaxed">
            Featured artisan community: Kelompok Tenun Perempuan Klaten & Mitra Pengrajin Mandiri.
          </p>
        </div>

        <!-- Tombol -->
        <div class="pt-4">
          <a href="/artisan" class="inline-flex justify-center items-center min-h-[48px] px-7 py-3 rounded-full border border-[#2E4A36] text-[#2E4A36] font-['Figtree'] font-semibold text-base hover:bg-[#2E4A36] hover:text-white transition-all duration-300 no-underline">
            Meet the artisans
          </a>
        </div>

      </div>

    </div>
  </div>
</section>