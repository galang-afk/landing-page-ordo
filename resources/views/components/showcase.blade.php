<section class="relative -mt-40 z-10">
    <div class="relative max-w-7xl mx-auto px-6">

        {{-- DESKTOP --}}
        <div class="relative hidden md:flex justify-center">

            {{-- GROUP UTAMA (FITUR 2 - 3 - 4) --}}
            <div class="relative flex items-end gap-[28.71px]">

                {{-- FITUR 2 --}}
                <img
                    src="{{ asset('assets/fitur-2.png') }}"
                    alt=""
                    class="relative
                           w-[247.25px] h-[326.22px]
                           rounded-[9.57px]
                           shadow-xl
                           z-10"
                >

                {{-- FITUR 3 (FOCUS) --}}
                <img
                    src="{{ asset('assets/fitur-3.png') }}"
                    alt=""
                    class="relative
                           w-[337px] h-[364px]
                           scale-110
                           shadow-2xl
                           z-30"
                >

                {{-- FITUR 4 --}}
                <img
                    src="{{ asset('assets/fitur-4.png') }}"
                    alt=""
                    class="relative
                           w-[247.25px] h-[326.22px]
                           rounded-[9.57px]
                           shadow-xl
                           z-10"
                >

                {{-- FITUR 1 (NEMPEL KE SISI FITUR 2) --}}
                <img
                    src="{{ asset('assets/fitur-1.png') }}"
                    alt=""
                    class="absolute
                        top-[66.2px]
                        -left-[96px]
                        shadow-lg
                        z-20"
                />
                {{-- FITUR 5 (NEMPEL KE SISI FITUR 4) --}}
                <img
                    src="{{ asset('assets/fitur-5.png') }}"
                    alt=""
                    class="absolute
                           bottom-[20px]
                           -right-[66px]
                           shadow-lg
                           z-20"
                >

            </div>
        </div>

        {{-- MOBILE --}}
        <div class="md:hidden flex justify-center">
            <img
                src="{{ asset('assets/fitur-3.png') }}"
                alt=""
                class="w-[280px] rounded-2xl shadow-2xl"c:\Users\Galang\AppData\Local\Packages\MicrosoftWindows.Client.CBS_cw5n1h2txyewy\TempState\ScreenClip\{C81955B2-271C-4A4E-8D33-1643B32B197C}.png
            >
        </div>

    </div>
</section>
