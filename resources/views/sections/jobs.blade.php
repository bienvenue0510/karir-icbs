<section id="lowongan" class="relative overflow-hidden bg-[#DCECF7] py-20 lg:py-28">

    {{-- Temporary fallback data --}}
    @php
        $jobs = $jobs ?? collect([
            (object) [
                'id' => 1,
                'title' => 'Web Developer',
                'department' => 'Information Technology',
                'type' => 'Full Time',
                'location' => 'Sarilamak, Sumatera Barat',
                'description' => 'Mengembangkan dan memelihara sistem digital untuk mendukung kebutuhan operasional dan pendidikan ICBS.',
                'is_active' => true,
            ],
            (object) [
                'id' => 2,
                'title' => 'Guru Bahasa Arab',
                'department' => 'Akademik',
                'type' => 'Full Time',
                'location' => 'Sarilamak, Sumatera Barat',
                'description' => 'Menjadi bagian dari tim pendidik dalam membimbing santri melalui pembelajaran Bahasa Arab yang berkualitas.',
                'is_active' => true,
            ],
            (object) [
                'id' => 3,
                'title' => 'Staff Administrasi',
                'department' => 'Administrasi',
                'type' => 'Full Time',
                'location' => 'Sarilamak, Sumatera Barat',
                'description' => 'Mendukung kegiatan administrasi dan operasional untuk memastikan proses kerja berjalan efektif.',
                'is_active' => true,
            ],
        ]);
    @endphp


    {{-- Decorative Doodles --}}
    <div class="pointer-events-none absolute -left-16 top-10 h-36 w-36 rounded-full border-2 border-[#17365D]/10"></div>

    <div class="pointer-events-none absolute left-20 top-24 h-3 w-3 rounded-full bg-[#F15A24]/40"></div>

    <div class="pointer-events-none absolute left-32 top-32 h-8 w-8 rotate-45 border border-[#17365D]/10"></div>

    <div class="pointer-events-none absolute right-16 top-12 h-20 w-20 rounded-full border border-[#F15A24]/15"></div>

    <div class="pointer-events-none absolute right-28 top-32 flex gap-2">
        <span class="h-2 w-2 rounded-full bg-[#F15A24]/40"></span>
        <span class="h-2 w-2 rounded-full bg-[#17365D]/20"></span>
        <span class="h-2 w-2 rounded-full bg-[#F15A24]/25"></span>
    </div>

    <div class="pointer-events-none absolute -bottom-20 left-1/3 h-48 w-48 rounded-full border-2 border-white/70"></div>

    <div class="pointer-events-none absolute bottom-20 right-16 h-14 w-14 rotate-12 rounded-xl border border-[#F15A24]/15"></div>

    <div class="pointer-events-none absolute bottom-12 right-32 h-2 w-2 rounded-full bg-[#17365D]/20"></div>


    <div class="mx-auto max-w-7xl px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="relative z-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">

            <div>

                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#F15A24]">
                    Lowongan Tersedia
                </p>

                <h2 class="mt-3 text-3xl font-bold tracking-tight text-[#17365D] sm:text-4xl">
                    Temukan kesempatanmu di ICBS
                </h2>

                <p class="mt-4 max-w-2xl text-base leading-7 text-slate-600">
                    Jelajahi berbagai kesempatan untuk bergabung dan
                    berkembang bersama keluarga besar ICBS.
                </p>

            </div>

            {{-- View All Jobs --}}
            <a
                href="/lowongan"
                class="inline-flex w-fit items-center text-sm font-semibold text-[#17365D] transition hover:text-[#F15A24]"
            >
                Lihat Semua Lowongan
                <span class="ml-2">→</span>
            </a>

        </div>


        {{-- Job Cards --}}
        <div class="relative z-10 mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">

            @forelse ($jobs as $job)

                <article class="rounded-2xl border border-white/80 bg-white p-6 shadow-sm">

                    {{-- Job Status --}}
                    <div class="flex items-start justify-between gap-4">

                        <span class="rounded-full bg-[#17365D]/10 px-3 py-1 text-xs font-semibold text-[#17365D]">
                            {{ $job->type }}
                        </span>

                        @if ($job->is_active)

                            <span class="flex items-center gap-1.5 text-xs font-medium text-emerald-600">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Dibuka
                            </span>

                        @else

                            <span class="text-xs font-medium text-slate-400">
                                Ditutup
                            </span>

                        @endif

                    </div>


                    {{-- Job Information --}}
                    <h3 class="mt-6 text-xl font-bold text-[#17365D]">
                        {{ $job->title }}
                    </h3>

                    <p class="mt-2 text-sm font-medium text-[#F15A24]">
                        {{ $job->department }}
                    </p>

                    <p class="mt-4 text-sm leading-6 text-slate-500">
                        {{ $job->description }}
                    </p>


                    {{-- Job Footer --}}
                    <div class="mt-6 flex items-center justify-between gap-4 border-t border-slate-100 pt-5">

                        <span class="text-xs leading-5 text-slate-500">
                            {{ $job->location }}
                        </span>

                        @if ($job->is_active)

                            <a
                                href="/lamar"
                                class="shrink-0 text-sm font-semibold text-[#17365D] transition hover:text-[#F15A24]"
                            >
                                Lamar →
                            </a>

                        @else

                            <span class="shrink-0 text-sm font-medium text-slate-400">
                                Ditutup
                            </span>

                        @endif

                    </div>

                </article>

            @empty

                {{-- Empty State --}}
                <div class="rounded-2xl border border-white/80 bg-white p-8 text-center shadow-sm md:col-span-2 lg:col-span-3">

                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-[#17365D]/10 text-[#17365D]">
                        —
                    </div>

                    <h3 class="mt-4 font-semibold text-[#17365D]">
                        Belum ada lowongan tersedia
                    </h3>

                    <p class="mt-2 text-sm text-slate-500">
                        Silakan cek kembali halaman ini secara berkala untuk melihat
                        informasi lowongan terbaru dari ICBS.
                    </p>

                </div>

            @endforelse

        </div>


        {{-- View All Jobs CTA --}}
        <div class="relative z-10 mt-10 text-center">

            <a
                href="/lowongan"
                class="inline-flex items-center rounded-xl bg-[#F15A24] px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#D94E1F]"
            >
                Lihat Semua Lowongan
                <span class="ml-2">→</span>
            </a>

        </div>

    </div>

</section>