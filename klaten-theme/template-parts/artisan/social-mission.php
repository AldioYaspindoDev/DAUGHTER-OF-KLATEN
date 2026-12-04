<?php 

?>

<section class="artisan-social-mission bg-[#F4F5EE] px-4 pt-9 pb-5">
    <div class="mx-auto grid w-full max-w-[1280px] grid-cols-1 items-stretch gap-5 sm:grid-cols-[minmax(0,0.704fr)_minmax(0,1fr)] sm:gap-6">
        <article class="artisan-social-mission__card flex min-h-[226px] flex-col justify-between rounded-lg bg-[#E7E9DE] p-6 text-[#34463B]">
            <div>
                <h2 class="artisan-social-mission__title uppercase tracking-wide">
                    The Social Mission
                </h2>
                <p class="artisan-social-mission__quote mt-2">
                    “Being a microenterprise with strong social positioning of working with women entrepreneurs or women artisans, we are fully aware that social values alone cannot sustain a venture without creation ingenuity and a disciplined production process that answers market demand. Creativity and innovation are what elevate our competitive advantage.”
                </p>
            </div>

            <footer class="artisan-social-mission__attribution mt-6">
                <p class="artisan-social-mission__founder-name font-semibold">
                    Harning Mardjuki
                </p>
                <p class="artisan-social-mission__founder-role">
                    Founder, Daughter of Klaten
                </p>
            </footer>
        </article>

        <figure class="artisan-social-mission__image aspect-[1.74] overflow-hidden rounded-lg">
            <img
                class="h-full w-full object-cover object-center"
                src="<?php echo esc_url(get_theme_file_uri('/images/kontak.jpg')); ?>"
                alt="Daughter of Klaten artisans working at a handloom"
                loading="lazy"
            >
        </figure>
    </div>
</section>
