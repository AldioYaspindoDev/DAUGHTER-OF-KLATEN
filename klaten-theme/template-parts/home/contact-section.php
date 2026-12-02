<?php
// Kontak section
?>

<section id="contact" class="w-full bg-[#2E4A36] flex justify-center py-20 lg:py-28 overflow-hidden">
    <div class="w-full max-w-[1380px] px-6 sm:px-10 lg:px-24 mx-auto">

        <!-- Grid 2 Kolom -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 lg:gap-20 items-center">

            <!-- KOLOM KIRI: Informasi Kontak -->
            <!-- Menggunakan gap-10 agar jarak antar blok konsisten -->
            <div class="flex flex-col justify-start items-start gap-10">

                <!-- Judul & Deskripsi -->
                <div class="flex flex-col gap-4">
                    <h1 class="m-0 text-4xl sm:text-5xl lg:text-6xl font-normal text-[#F4F5EE] font-['Young_Serif'] leading-tight">
                        Looking for woven<br class="hidden sm:block" /> pieces for your shop,<br class="hidden sm:block" /> event, or home?
                    </h1>
                    <p class="m-0 text-lg sm:text-xl text-[#E7E9DC] font-['Figtree'] leading-relaxed">
                        Tell us what you need. We will reply with options, materials, and lead time.
                    </p>
                </div>

                <!-- Detail Kontak -->
                <!-- Menggunakan gap-6 untuk jarak antar baris kontak -->
                <div class="flex flex-col gap-6 w-full">
                    
                    <!-- Nama & Alamat -->
                    <div class="flex flex-col gap-1.5">
                        <h3 class="m-0 text-xl font-semibold text-[#F4F5EE] font-['Figtree']">
                            Harning Mardjuki
                        </h3>
                        <p class="m-0 text-base text-[#E7E9DC] font-['Figtree'] leading-relaxed">
                            Pesona Depok Blok O no. 6 Depok 16431 Indonesia
                        </p>
                    </div>

                    <!-- Email & WA -->
                    <div class="flex flex-col gap-3">
                        <!-- Email -->
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-bold text-[#E7E9DC] font-['Figtree'] w-16 shrink-0">Email:</span>
                            <a href="mailto:harning@daughterofklaten.com" class="text-base text-white font-['Figtree'] border-b border-[#E7E9DC]/50 hover:border-white transition-colors pb-0.5 no-underline break-all">
                                harning@daughterofklaten.com
                            </a>
                        </div>

                        <!-- Mobile / WA -->
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-bold text-[#E7E9DC] font-['Figtree'] w-16 shrink-0">WA:</span>
                            <a href="https://wa.me/62818908507" target="_blank" rel="noopener noreferrer" class="text-base text-white font-['Figtree'] hover:text-stone-300 transition-colors no-underline">
                                +62 818 908507
                            </a>
                        </div>

                        <!-- Social Media -->
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-bold text-[#E7E9DC] font-['Figtree'] w-16 shrink-0">Social:</span>
                            <a href="https://instagram.com/daughterofklaten" target="_blank" class="text-base text-white font-['Figtree'] border-b border-[#E7E9DC]/50 hover:border-white transition-colors pb-0.5 no-underline">
                                @daughterofklaten
                            </a>
                        </div>
                    </div>

                </div>
            </div>

            <!-- KOLOM KANAN: Peta Lokasi (Google Maps) -->
            <div class="w-full h-[350px] sm:h-[450px] lg:h-[500px] rounded-xl overflow-hidden relative shadow-lg">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126519.33863309941!2d110.62285762172006!3d-7.712165235967822!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e7a416389cafa5d%3A0x3027a76e352bad0!2sKlaten%2C%20Kabupaten%20Klaten%2C%20Jawa%20Tengah!5e0!3m2!1sid!2sid!4v1796094669857!5m2!1sid!2sid" 
                    class="absolute inset-0 w-full h-full border-0" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="strict-origin-when-cross-origin">
                </iframe>
            </div>

        </div>
    </div>
</section>