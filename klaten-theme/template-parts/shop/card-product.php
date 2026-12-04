<?php
// Product cards linked to their product detail pages.
$products = klaten_shop_products();
?>

<section class="w-full bg-[#F9FAF3] py-16 lg:py-24 flex justify-center">
  <div class="w-full max-w-[1280px] px-6 sm:px-10 lg:px-12 mx-auto">

    <!-- Header Section (Opsional) -->
    <div class="mb-12 flex flex-col items-start">
      <h2 class="m-0 text-3xl sm:text-4xl font-bold text-[#183321] font-['Young_Serif']">Our Collection</h2>
    </div>

    <!-- Grid Container: 1 kolom di HP, 2 di Tablet, 3 di Desktop -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-8">

      <?php foreach ($products as $product_slug => $product) : ?>
        <article class="bg-white rounded-[10px] border border-[#2E4A36] p-2 flex flex-col group w-full transition-shadow hover:shadow-lg">
          <a href="<?php echo esc_url(home_url('/shop/' . $product_slug . '/')); ?>" class="relative block w-full aspect-[4/3] rounded-[5px] overflow-hidden bg-[#F3F4ED]" aria-label="View <?php echo esc_attr($product['title']); ?> details">
            <img src="<?php echo esc_url($product['image']); ?>" alt="<?php echo esc_attr($product['title']); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" loading="lazy" />
          </a>

          <div class="flex flex-col flex-grow p-2 pt-4">
            <h3 class="text-2xl font-normal text-[#183321] leading-tight m-0 mb-2">
              <?php echo esc_html($product['title']); ?>
            </h3>
            <div class="flex flex-col gap-1 text-[14px] font-['Figtree'] text-[#424842] mb-6">
              <?php foreach ($product['dimensions'] as $dimension) : ?>
                <p class="m-0"><?php echo esc_html($dimension); ?></p>
              <?php endforeach; ?>
              <p class="m-0 mt-1"><span class="font-semibold text-[#1A1C18]">Pricing:</span> <?php echo esc_html($product['price']); ?></p>
            </div>
            <div class="mt-auto">
              <a href="<?php echo esc_url(home_url('/shop/' . $product_slug . '/')); ?>" class="w-full h-[42px] flex items-center justify-center gap-2 bg-[#E8E9E2] hover:bg-[#dcddd6] rounded-[2px] text-[#1A1C18] text-[14px] font-semibold font-['Figtree'] tracking-wide transition-colors no-underline">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                </svg>
                Quick Details
              </a>
            </div>
          </div>
        </article>
      <?php endforeach; ?>

    </div>
  </div>
</section>