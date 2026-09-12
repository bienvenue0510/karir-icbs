<footer
    id="footer"
    class="relative overflow-hidden bg-[#021732] text-white"
>

    {{-- Decorative Doodles --}}
    <div class="pointer-events-none absolute -left-16 top-10 h-40 w-40 rounded-full border-2 border-white/5"></div>

    <div class="pointer-events-none absolute left-24 top-24 h-3 w-3 rounded-full bg-[#F15A24]/30"></div>

    <div class="pointer-events-none absolute left-36 top-36 h-8 w-8 rotate-45 border border-white/10"></div>

    <div class="pointer-events-none absolute left-16 bottom-24 h-14 w-14 rotate-12 rounded-xl border border-[#F15A24]/10"></div>

    <div class="pointer-events-none absolute left-[28%] top-14 hidden lg:block">
        <div class="relative h-8 w-8">
            <span class="absolute left-1/2 top-0 h-8 w-px -translate-x-1/2 bg-[#F15A24]/15"></span>
            <span class="absolute left-0 top-1/2 h-px w-8 -translate-y-1/2 bg-[#F15A24]/15"></span>
        </div>
    </div>

    <div class="pointer-events-none absolute right-10 top-12 h-20 w-20 rotate-12 rounded-2xl border-2 border-[#F15A24]/10"></div>

    <div class="pointer-events-none absolute right-28 top-36 h-3 w-3 rounded-full bg-white/10"></div>

    <div class="pointer-events-none absolute right-16 bottom-10 h-48 w-48 rounded-full border-2 border-white/5"></div>

    <div class="pointer-events-none absolute right-56 bottom-24 h-10 w-10 rotate-45 border border-[#F15A24]/10"></div>


    <div class="relative z-10 mx-auto max-w-7xl px-6 py-14 lg:px-8">

        <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-4">

            {{-- Brand --}}
            <div class="lg:col-span-2">

                <a
                    href="/"
                    class="inline-flex items-center gap-3"
                >

                    <img
                        src="{{ asset('pictures/sdm.png') }}"
                        alt="Logo SDM ICBS"
                        class="h-12 w-auto object-contain"
                    >

                    <div class="leading-tight">

                        <p class="font-bold text-white">
                            ICBS Career
                        </p>

                        <p class="text-xs text-white/50">
                            Karir & Rekrutmen
                        </p>

                    </div>

                </a>


                <p class="mt-5 max-w-md text-sm leading-7 text-white/60">
                    Temukan kesempatan untuk tumbuh, berkontribusi,
                    dan menjadi bagian dari perjalanan Insan Cendekia
                    Boarding School.
                </p>

            </div>


            {{-- Navigation --}}
            <div>

                <h3 class="text-sm font-semibold text-white">
                    Navigasi
                </h3>

                <ul class="mt-5 space-y-3 text-sm text-white/60">

                    <li>
                        <a
                            href="#tentang"
                            class="transition hover:text-white"
                        >
                            Tentang ICBS
                        </a>
                    </li>

                    <li>
                        <a
                            href="#lowongan"
                            class="transition hover:text-white"
                        >
                            Lowongan
                        </a>
                    </li>

                    <li>
                        <a
                            href="/lamar"
                            class="transition hover:text-white"
                        >
                            Lamar Sekarang
                        </a>
                    </li>

                </ul>

            </div>


            {{-- Contact --}}
            <div>

                <h3 class="text-sm font-semibold text-white">
                    Hubungi Kami
                </h3>

                <ul class="mt-5 space-y-4 text-sm leading-6 text-white/60">

                    <li>
                        <span class="block text-white/40">
                            Telepon
                        </span>

                        <a
                            href="tel:0752796602"
                            class="transition hover:text-white"
                        >
                            (0752) 796602
                        </a>
                    </li>

                    <li>
                        <span class="block text-white/40">
                            WhatsApp
                        </span>

                        <a
                            href="https://wa.me/6285297487511"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="transition hover:text-white"
                        >
                            0852-9748-7511
                        </a>
                    </li>

                </ul>

            </div>

        </div>


        {{-- Social Media --}}
        <div class="mt-10 border-t border-white/10 pt-8">

            <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">

                <div>

                    <p class="text-sm font-semibold text-white">
                        Ikuti ICBS
                    </p>

                    <p class="mt-1 text-sm text-white/50">
                        Dapatkan informasi terbaru seputar ICBS.
                    </p>

                </div>


                <div class="flex flex-col gap-3 text-sm text-white/60">

                    <div>
                        <span class="text-white/40">
                            Instagram :
                        </span>

                        <a
                            href="https://www.instagram.com/icbspayakumbuhofficial/"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="transition hover:text-white"
                        >
                            @icbspayakumbuhofficial
                        </a>
                    </div>


                    <div>
                        <span class="text-white/40">
                            Facebook :
                        </span>

                        <a
                            href="https://www.facebook.com/icbspayakumbuh"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="transition hover:text-white"
                        >
                            Insan Cendekia Boarding School Payakumbuh
                        </a>
                    </div>


                    <div>
                        <span class="text-white/40">
                            Tiktok :
                        </span>

                        <a
                            href="https://www.tiktok.com/@icbspayakumbuhofficial?_r=1&_t=ZS-99ddre4bAw8"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="transition hover:text-white"
                        >
                            ICBS Payakumbuh Official
                        </a>
                    </div>

                </div>

            </div>

        </div>


        {{-- Bottom --}}
        <div class="mt-8 flex flex-col gap-3 border-t border-white/10 pt-6 text-sm text-white/40 sm:flex-row sm:items-center sm:justify-between">

            <p>
                © {{ date('Y') }} ICBS Career. All rights reserved.
            </p>

            <p>
                Insan Cendekia Boarding School
            </p>

        </div>

    </div>

</footer>