<!-- OUTER: untuk center di layar -->
<div class="w-full flex justify-center">

    <!-- SECTION: FIXED SIZE -->
    <div
      class="w-[1441px] h-[546px] text-white
             bg-[#101036]
             bg-[radial-gradient(circle_at_center,#FFFFFF20_0%,#5296FB20_30%,#101036_70%)]
             flex items-center"
    >

        <!-- CONTENT WRAPPER -->
        <div class="max-w-6xl mx-auto px-6 flex items-center">

            <!-- FOTO -->
            <div class="w-56 h-56 rounded-3xl overflow-hidden flex-shrink-0">
                <img
                    src="{{ asset('assets/COFounder.png') }}"
                    alt="Louis Tiong"
                    class="w-full h-full object-cover"
                >
            </div>

            <!-- GAP 48px -->
            <div class="w-12"></div>

            <!-- TEXT -->
            <div class="relative w-[631px]">

                <!-- QUOTE ICON -->
                <img
                    src="{{ asset('assets/quote.png') }}"
                    alt="quote"
                    class="absolute top-0 -right-6 w-8"
                />

                <!-- TESTIMONIAL -->
                <p class="w-[631px] font-outfit font-normal text-[32px] leading-none tracking-normal">
                    Setelah bekerja dengan tim ORDO dan hasilnya sangat baik.
                    Etos kerja dan kualitas dan kecepatan kerja yang luar biasa.
                    Sangat recommended ORDO!
                </p>

                <!-- AUTHOR -->
                <div class="mt-10">
                    <p class="font-semibold text-lg">Louis Tiong</p>
                    <p class="text-sm text-white/70">
                        Co-Founder & Creative Director Daybrand Studio
                    </p>
                </div>

            </div>

        </div>
    </div>

</div>
