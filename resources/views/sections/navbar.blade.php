<nav class="sticky top-0 z-50 border-b border-white/10 bg-[#021732]">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">

        {{-- Logo --}}
        <a href="{{ url('/') }}" class="flex items-center gap-3">
            <img
                src="{{ asset('pictures/sdm.png') }}"
                alt="Logo SDM ICBS"
                class="h-12 w-auto object-contain"
            >

            <div class="leading-tight">
                <p class="text-sm font-bold tracking-wide text-white">
                    ICBS
                </p>

                <p class="text-xs text-white/60">
                    Karir & Rekrutmen
                </p>
            </div>
        </a>


        {{-- Navigation --}}
        <div class="hidden items-center gap-8 md:flex">

            <a
                href="{{ url('/#tentang') }}"
                class="text-sm font-medium text-white/80 transition hover:text-white"
            >
                Tentang ICBS
            </a>

            <a
                href="{{ route('jobs.index') }}"
                class="text-sm font-medium text-white/80 transition hover:text-white"
            >
                Lowongan
            </a>

            <a
                href="{{ url('/#tentang') }}"
                class="text-sm font-medium text-white/80 transition hover:text-white"
            >
                About
            </a>

        </div>


        {{-- CTA --}}
        <a
            href="{{ route('applications.create') }}"
            class="rounded-xl bg-[#F15A24] px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#D94E1F] hover:shadow-md"
        >
            Klik bergabung bersama kami
        </a>

    </div>
</nav>