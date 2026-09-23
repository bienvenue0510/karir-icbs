@extends('layouts.app')

@section('title', 'Semua Lowongan — Karir ICBS')

@section('content')

    @include('sections.navbar')


    <section class="relative overflow-hidden bg-[#DCECF7] py-20 lg:py-28">

        {{-- Decorative Doodles --}}
        <div class="pointer-events-none absolute -left-16 top-10 h-36 w-36 rounded-full border-2 border-[#17365D]/10"></div>

        <div class="pointer-events-none absolute left-20 top-24 h-3 w-3 rounded-full bg-[#F15A24]/40"></div>

        <div class="pointer-events-none absolute right-16 top-12 h-20 w-20 rounded-full border border-[#F15A24]/15"></div>

        <div class="pointer-events-none absolute -bottom-20 left-1/3 h-48 w-48 rounded-full border-2 border-white/70"></div>


        <div class="mx-auto max-w-7xl px-6 lg:px-8">

            {{-- Header --}}
            <div class="relative z-10 max-w-3xl">

                <p class="text-sm font-semibold uppercase tracking-[0.2em] text-[#F15A24]">
                    Karir ICBS
                </p>

                <h1 class="mt-3 text-3xl font-bold tracking-tight text-[#17365D] sm:text-4xl lg:text-5xl">
                    Semua Lowongan
                </h1>

                <p class="mt-5 text-base leading-7 text-slate-600">
                    Temukan berbagai kesempatan untuk bergabung dan berkembang
                    bersama keluarga besar ICBS.
                </p>

            </div>


            {{-- Job List --}}
            <div class="relative z-10 mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">

                @forelse ($jobs as $job)

                    <article class="rounded-2xl border border-white/80 bg-white p-6 shadow-sm">

                        {{-- Job Status --}}
                        <div class="flex items-start justify-between gap-4">

                            <span class="rounded-full bg-[#17365D]/10 px-3 py-1 text-xs font-semibold text-[#17365D]">
                                Full Time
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
                        <h2 class="mt-6 text-xl font-bold text-[#17365D]">
                            {{ $job->formasi }}
                        </h2>

                        @if ($job->formasi === 'Guru Bidang Studi' && $job->bidang_studi)

                            <p class="mt-2 text-sm font-medium text-[#F15A24]">
                                {{ $job->bidang_studi }}
                            </p>

                        @elseif ($job->formasi === 'Karyawan' && $job->bagian)

                            <p class="mt-2 text-sm font-medium text-[#F15A24]">
                                {{ $job->bagian }}
                            </p>

                        @endif

                        <p class="mt-4 text-sm leading-6 text-slate-500">
                            {{ $job->deskripsi }}
                        </p>


                        {{-- Job Footer --}}
                        <div class="mt-6 flex items-center justify-end border-t border-slate-100 pt-5">

                            @if ($job->is_active)

                                <a
                                    href="{{ route('applications.create', array_filter([
                                        'job_posting_id' => $job->id,
                                        'formasi' => $job->formasi,
                                        'bidang_studi' => $job->bidang_studi,
                                        'bagian' => $job->bagian,
                                    ])) }}"
                                    class="text-sm font-semibold text-[#17365D] transition hover:text-[#F15A24]"
                                >
                                    Lamar →
                                </a>

                            @else

                                <span class="text-sm font-medium text-slate-400">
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

                        <h2 class="mt-4 font-semibold text-[#17365D]">
                            Belum ada lowongan
                        </h2>

                        <p class="mt-2 text-sm text-slate-500">
                            Silakan cek kembali halaman ini secara berkala untuk melihat
                            informasi lowongan terbaru dari ICBS.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>

    </section>


    @include('sections.footer')

@endsection