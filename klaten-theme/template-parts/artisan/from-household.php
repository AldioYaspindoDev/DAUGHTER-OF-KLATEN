<?php 

?>

<section class="artisan-household bg-[#F4F5EE] px-2 pt-6 pb-3">
    <div class="mx-auto w-full max-w-[1280px]">
        <div class="grid grid-cols-1 items-start gap-5 min-[480px]:grid-cols-[minmax(0,0.76fr)_minmax(0,1fr)]">
            <div class="artisan-household__copy">
                <h2 class="artisan-household__title font-semibold uppercase text-[#26342B]">
                    From Household Waste to High Craft: Awul &amp; Perca
                </h2>
                <p class="artisan-household__intro mt-2 text-justify text-neutral-700">
                    “Another story: cooperation builds through community facilitators with 5–10 community groups around Yogyakarta organizing the supply of recycled household waste to produce awul as part of Daughter of Klaten items, each with 10–20 active members. The facilitator actively engages with every group and developed her own handicraft business. Her name became one of Daughter of Klaten’s signature folded shopping bags: the Lestari Bag.”
                </p>
            </div>

            <figure class="artisan-household__image aspect-[1.67] overflow-hidden rounded-lg">
                <img
                    class="h-full w-full object-cover object-center"
                    src="<?php echo esc_url(get_theme_file_uri('/images/kainperca.webp')); ?>"
                    alt="Colorful fabric offcuts ready to be sorted for craft production"
                    loading="lazy"
                >
            </figure>
        </div>

        <ol class="mt-5 grid grid-cols-2 gap-2 min-[480px]:grid-cols-4">
            <li class="artisan-household__phase min-h-[87px] rounded-lg bg-[#E7E9DE] p-2">
                <p class="artisan-household__phase-label font-semibold uppercase tracking-wide text-neutral-700">
                    Phase 01
                </p>
                <h3 class="artisan-household__phase-title mt-1 text-neutral-800">
                    Clean Collection
                </h3>
                <p class="artisan-household__phase-description mt-1 text-zinc-600">
                    Sorting discarded food packaging, flour bags, and clean post-consumer plastic sachets across 5–10 neighborhood groups.
                </p>
            </li>

            <li class="artisan-household__phase min-h-[87px] rounded-lg bg-[#E7E9DE] p-2">
                <p class="artisan-household__phase-label font-semibold uppercase tracking-wide text-neutral-700">
                    Phase 02
                </p>
                <h3 class="artisan-household__phase-title mt-1 text-neutral-800">
                    Sanitizing &amp; Sun-Drying
                </h3>
                <p class="artisan-household__phase-description mt-1 text-zinc-600">
                    Thorough natural soap washing, sanitization, and warm equatorial sun-drying, preserving the raw graphic texture of the packaging.
                </p>
            </li>

            <li class="artisan-household__phase min-h-[87px] rounded-lg bg-[#E7E9DE] p-2">
                <p class="artisan-household__phase-label font-semibold uppercase tracking-wide text-neutral-700">
                    Phase 03
                </p>
                <h3 class="artisan-household__phase-title mt-1 text-neutral-800">
                    Awul &amp; Perca Preparation
                </h3>
                <p class="artisan-household__phase-description mt-1 text-zinc-600">
                    Shredding clean packaging foils into uniform yarn-ready ribbons ('awul') and cutting vintage batik scraps ('perca').
                </p>
            </li>

            <li class="artisan-household__phase min-h-[87px] rounded-lg bg-[#E7E9DE] p-2">
                <p class="artisan-household__phase-label font-semibold uppercase tracking-wide text-neutral-700">
                    Phase 04
                </p>
                <h3 class="artisan-household__phase-title mt-1 text-neutral-800">
                    The Lestari Bag Assembly
                </h3>
                <p class="artisan-household__phase-description mt-1 text-zinc-600">
                    Stitched into compact, washable shopping bags and home storage with sustainable certified wood hardware.
                </p>
            </li>
        </ol>
    </div>
</section>
