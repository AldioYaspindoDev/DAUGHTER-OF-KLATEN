<?php
/**
 * Footer template
 */
?>

<!-- FOOTER MULAI -->
<footer class="w-full bg-[#2E4A36] border-t border-stone-200/20 flex justify-center">
  
  <!-- Container Utama -->
  <div class="w-full max-w-[1280px] px-6 sm:px-10 pt-16 pb-8 flex flex-col justify-start items-start">
    
    <div class="w-full max-w-[1200px] mx-auto flex flex-col justify-start items-start gap-12 lg:gap-16">
      
      <!-- Grid 3 Kolom (Responsif: 1 kolom di HP, 3 kolom di Desktop) -->
      <div class="w-full grid grid-cols-1 md:grid-cols-3 gap-12 md:gap-8 items-start">
        
        <!-- KOLOM 1: Brand & Deskripsi -->
        <div class="flex flex-col justify-start items-start gap-2">
          <h2 class="text-stone-100 text-2xl font-normal font-['Young_Serif'] leading-9 m-0">
            <?php bloginfo('name'); ?>
          </h2>
          <div class="w-full max-w-xs mt-2">
            <p class="text-stone-200 text-base font-normal font-['Figtree'] leading-6 m-0">
              Bring closer woven craft from women micro-enterprises.
            </p>
          </div>
          <div class="w-full pt-3 opacity-90">
            <p class="text-stone-200 text-sm font-normal font-['Figtree'] leading-5 m-0">
              Responsible creation to craft every meaningful opportunity.
            </p>
          </div>
        </div>

        <!-- KOLOM 2: Navigation Dinamis -->
        <div class="flex flex-col justify-start items-start gap-4">
          <h3 class="text-stone-100 text-sm font-semibold font-['Figtree'] uppercase leading-6 tracking-wide m-0">
            Navigation
          </h3>
          <nav class="flex flex-col gap-2.5 w-full">
            <?php if(function_exists('wp_nav_menu')) {
                wp_nav_menu( array(
                  'theme_location' => 'menu_1',
                  'container'      => false,
                  'menu_class'     => 'flex flex-col gap-2.5 list-none m-0 p-0',
                  'fallback_cb'    => 'wp_page_menu',
                  'link_before'    => '<span class="text-stone-200 text-sm font-normal font-[\'Figtree\'] leading-6 hover:text-white transition-colors">',
                  'link_after'     => '</span>'
                ));
            } else { menu_1_default(); } ?>
          </nav>
        </div>

        <!-- KOLOM 3: Categories (Hardcoded sesuai desain) -->
        <div class="flex flex-col justify-start items-start gap-4">
          <h3 class="text-stone-100 text-sm font-semibold font-['Figtree'] uppercase leading-6 tracking-wide m-0">
            Categories
          </h3>
          <div class="flex flex-col justify-start items-start gap-2.5 w-full">
            <a href="#" class="text-stone-200 text-sm font-normal font-['Figtree'] leading-6 hover:text-white transition-colors no-underline">Meeting Lurik and Ikat</a>
            <a href="#" class="text-stone-200 text-sm font-normal font-['Figtree'] leading-6 hover:text-white transition-colors no-underline">Recycled Material – Awul</a>
            <a href="#" class="text-stone-200 text-sm font-normal font-['Figtree'] leading-6 hover:text-white transition-colors no-underline">Recycled Material – Perca</a>
            <a href="#" class="text-stone-200 text-sm font-normal font-['Figtree'] leading-6 hover:text-white transition-colors no-underline">Coconut Fibre</a>
            <a href="#" class="text-stone-200 text-sm font-normal font-['Figtree'] leading-6 hover:text-white transition-colors no-underline">Fashion Accessories</a>
            <a href="#" class="text-stone-200 text-sm font-normal font-['Figtree'] leading-6 hover:text-white transition-colors no-underline">Small Gift</a>
          </div>
        </div>

      </div>

      <!-- BAGIAN BAWAH (Copyright & Info Tambahan) -->
      <div class="w-full pt-8 border-t border-stone-200/10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div class="w-full md:w-auto text-left">
          <p class="text-stone-200 text-sm font-normal font-['Figtree'] leading-6 m-0">
            &copy; <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?>. Klaten, Central Java. All rights reserved.
          </p>
        </div>
        
        <!-- 
          CATATAN: Desain asli Anda menaruh ini di kanan. 
          Saya tetap mempertahankan link "Designed by Bali Web Design" dari kode lama Anda 
          agar fungsi/backlink Anda tidak hilang. Jika tidak butuh, bisa dihapus.
        -->
        <div class="w-full md:w-auto text-left md:text-right">
          <p class="text-stone-200 text-sm font-normal font-['Figtree'] leading-6 m-0">
            Handwoven with care by female micro-entrepreneurs. <span class="hidden md:inline">·</span>
            <br class="md:hidden">
            <a class="hover:text-white transition-colors underline decoration-stone-500 underline-offset-4" href="https://www.baliorange.net/webdesign.php" target="_blank" rel="noopener noreferrer">Designed by Bali Web Design</a>
          </p>
        </div>
      </div>

    </div>
  </div>
</footer>
  </div>

<!-- FUNGSI WAJIB WORDPRESS (JANGAN DIHAPUS) -->
<?php wp_footer(); ?> 

</body>
</html>