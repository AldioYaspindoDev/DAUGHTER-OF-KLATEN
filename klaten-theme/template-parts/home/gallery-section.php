<?php
// Gallery Section
?>

<section class="w-full bg-[#F4F5EE] flex justify-center py-16 lg:py-24 overflow-hidden">
  <div class="w-full max-w-[1380px] px-6 sm:px-10 lg:px-16 mx-auto flex flex-col justify-start items-start gap-8">
    
    <!-- HEADER (Judul & Tombol) -->
    <div class="w-full flex flex-col sm:flex-row justify-between items-start sm:items-end gap-6 sm:gap-0">
      <div class="flex flex-col justify-start items-start gap-4">
        <h1 class="m-0 text-4xl sm:text-6xl font-bold text-[#2E4A36] font-['Young_Serif'] leading-tight">
          Gallery
        </h1>
        <p class="m-0 text-lg sm:text-2xl text-[#5B3F2C] font-['Figtree'] leading-relaxed max-w-[576px]">
          Glimpses of loom, thread, and life in the workshop.
        </p>
      </div>
      
      <!-- Tombol See Full Gallery -->
      <a href="/gallery" class="inline-flex pb-1 border-b border-[#9A7352] hover:border-[#2E4A36] transition-colors no-underline group">
        <span class="text-[#2E4A36] text-base font-semibold font-['Figtree'] leading-relaxed group-hover:text-black">
          See full gallery
        </span>
      </a>
    </div>

    <!-- AREA GALERI (Bisa Digeser) -->
    <!-- 
      overflow-x-auto: Membuat bisa scroll horizontal
      snap-x snap-mandatory: Membuat efek magnet saat digeser
      scrollbar-hide: (Opsional) Menyembunyikan scrollbar agar lebih cantik
      pb-8: Memberi ruang untuk scrollbar (jika tidak disembunyikan)
    -->
    <div class="w-full flex gap-4 sm:gap-6 overflow-x-auto snap-x snap-mandatory pb-8 scroll-smooth" style="scrollbar-width: none; -ms-overflow-style: none;">
      
      <!-- GAMBAR 1 -->
      <div class="snap-start shrink-0 w-[280px] sm:w-[360px] aspect-square rounded-[10px] overflow-hidden relative bg-[#E7E9DC] group cursor-pointer">
        <!-- Ganti URL di bawah dengan gambar asli Anda nanti -->
        <img src="https://images.unsplash.com/photo-1605333396654-4c63b2d5b140?q=80&w=600&auto=format&fit=crop" alt="Gallery Image 1" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
      </div>

      <!-- GAMBAR 2 -->
      <div class="snap-start shrink-0 w-[280px] sm:w-[360px] aspect-square rounded-[10px] overflow-hidden relative bg-[#E7E9DC] group cursor-pointer">
        <img src="https://images.unsplash.com/photo-1620799140188-3b2a02fd9a77?q=80&w=600&auto=format&fit=crop" alt="Gallery Image 2" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
      </div>

      <!-- GAMBAR 3 -->
      <div class="snap-start shrink-0 w-[280px] sm:w-[360px] aspect-square rounded-[10px] overflow-hidden relative bg-[#E7E9DC] group cursor-pointer">
        <img src="https://images.unsplash.com/photo-1558244661-d248897f7bc4?q=80&w=600&auto=format&fit=crop" alt="Gallery Image 3" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
      </div>

      <!-- GAMBAR 4 -->
      <div class="snap-start shrink-0 w-[280px] sm:w-[360px] aspect-square rounded-[10px] overflow-hidden relative bg-[#E7E9DC] group cursor-pointer">
        <img src="https://images.unsplash.com/photo-1590736969955-71cc94901144?q=80&w=600&auto=format&fit=crop" alt="Gallery Image 4" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
      </div>

      <!-- GAMBAR 5 (Tambahan agar lebih banyak) -->
      <div class="snap-start shrink-0 w-[280px] sm:w-[360px] aspect-square rounded-[10px] overflow-hidden relative bg-[#E7E9DC] group cursor-pointer">
        <img src="https://images.unsplash.com/photo-1590422749877-43d21df43859?q=80&w=600&auto=format&fit=crop" alt="Gallery Image 5" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
      </div>

      <!-- GAMBAR 6 (Tambahan agar lebih banyak) -->
      <div class="snap-start shrink-0 w-[280px] sm:w-[360px] aspect-square rounded-[10px] overflow-hidden relative bg-[#E7E9DC] group cursor-pointer">
        <img src="https://images.unsplash.com/photo-1615529182904-14819c35db37?q=80&w=600&auto=format&fit=crop" alt="Gallery Image 6" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
      </div>

    </div>
  </div>
</section>