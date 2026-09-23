@extends('admin.layouts.app')

@section('title', 'Dashboard — Admin Karir ICBS')

@section('heading', 'Dashboard')

@section('content')

    {{-- Welcome --}}
    <div class="relative overflow-hidden rounded-2xl bg-[#17365D] p-5 shadow-sm sm:p-6">

        {{-- Decorative Doodles --}}
        <div class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full border-2 border-white/10"></div>

        <div class="pointer-events-none absolute right-24 top-8 h-8 w-8 rotate-45 border border-[#F15A24]/30"></div>

        <div class="pointer-events-none absolute right-12 bottom-8 h-3 w-3 rounded-full bg-[#F15A24]/50"></div>

        <div class="relative z-10">

            <p class="text-sm font-medium text-[#F15A24]">
                Selamat datang kembali
            </p>

            <h2 class="mt-1.5 text-xl font-bold text-white sm:text-2xl">
                {{ auth()->user()->name }}
            </h2>

            <p class="mt-2 max-w-2xl text-sm leading-6 text-white/60">
                Kelola data pendaftar dan lowongan pekerjaan ICBS melalui
                panel administrasi ini.
            </p>

        </div>

    </div>


    {{-- Statistics --}}
    <div class="mt-6 grid gap-4 sm:grid-cols-3">

        {{-- Total Pendaftar --}}
        <div class="rounded-xl border border-slate-200 bg-white px-5 py-4 shadow-sm">

            <p class="text-xs font-medium text-slate-500">
                Total Pendaftar
            </p>

            <p class="mt-1.5 text-2xl font-bold text-[#17365D]">
                {{ $totalPendaftar }}
            </p>

            <p class="mt-1 text-[11px] text-slate-400">
                Pada rekrutmen yang sedang berjalan
            </p>

        </div>


        {{-- Pendaftar Baru --}}
        <div class="rounded-xl border border-slate-200 bg-white px-5 py-4 shadow-sm">

            <p class="text-xs font-medium text-slate-500">
                Pendaftar Baru
            </p>

            <p class="mt-1.5 text-2xl font-bold text-[#F15A24]">
                {{ $pendaftarBaru }}
            </p>

            <p class="mt-1 text-[11px] text-slate-400">
                Pendaftar yang masuk hari ini
            </p>

        </div>


        {{-- Lowongan Aktif --}}
        <div class="rounded-xl border border-slate-200 bg-white px-5 py-4 shadow-sm">

            <p class="text-xs font-medium text-slate-500">
                Lowongan Aktif
            </p>

            <p class="mt-1.5 text-2xl font-bold text-[#17365D]">
                {{ $jumlahLowonganAktif }}
            </p>

            <p class="mt-1 text-[11px] text-slate-400">
                Rekrutmen yang sedang berjalan
            </p>

        </div>

    </div>


    {{-- Recruitment Monitoring --}}
    <div class="mt-8">

        <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">

            <div>

                <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#F15A24]">
                    Monitoring Rekrutmen
                </p>

                <h2 class="mt-1.5 text-lg font-bold text-[#17365D]">
                    Rekrutmen Sedang Berjalan
                </h2>

                <p class="mt-1.5 text-sm text-slate-500">
                    Pantau jumlah pendaftar pada setiap periode rekrutmen yang sedang dibuka.
                </p>

            </div>

            <a
                href="{{ route('lowongan.index') }}"
                class="inline-flex w-fit items-center text-sm font-semibold text-[#17365D] transition hover:text-[#F15A24]"
            >
                Kelola Lowongan →
            </a>

        </div>


        @if ($lowonganAktif->count())

            <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">

                @foreach ($lowonganAktif as $job)

                    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">

                        {{-- Recruitment Status --}}
                        <div class="flex items-center justify-between gap-3">

                            <span class="flex items-center gap-1.5 text-xs font-semibold text-emerald-600">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Sedang Dibuka
                            </span>

                            <span class="text-[11px] text-slate-400">
                                {{ $job->opened_at?->format('d M Y') }}
                                —
                                {{ $job->closed_at?->format('d M Y') }}
                            </span>

                        </div>


                        {{-- Recruitment Information --}}
                        <h3 class="mt-4 text-base font-bold text-[#17365D]">
                            {{ $job->formasi }}
                        </h3>

                        @if ($job->formasi === 'Guru Bidang Studi' && $job->bidang_studi)

                            <p class="mt-1 text-sm font-medium text-[#F15A24]">
                                {{ $job->bidang_studi }}
                            </p>

                        @elseif ($job->formasi === 'Karyawan' && $job->bagian)

                            <p class="mt-1 text-sm font-medium text-[#F15A24]">
                                {{ $job->bagian }}
                            </p>

                        @elseif ($job->bagian)

                            <p class="mt-1 text-sm font-medium text-[#F15A24]">
                                {{ $job->bagian }}
                            </p>

                        @endif


                        {{-- Applicant Count --}}
                        <div class="mt-4 rounded-lg bg-[#DCECF7] px-4 py-3">

                            <div class="flex items-center justify-between gap-3">

                                <div>

                                    <p class="text-[11px] font-medium uppercase tracking-wide text-slate-500">
                                        Jumlah Pendaftar
                                    </p>

                                    <p class="mt-1 text-2xl font-bold text-[#17365D]">
                                        {{ $job->applications_count }}
                                    </p>

                                </div>

                                <a
                                    href="{{ route('admin.applications.index', ['job_posting_id' => $job->id]) }}"
                                    class="text-xs font-semibold text-[#F15A24] transition hover:text-[#17365D]"
                                >
                                    Lihat Kandidat →
                                </a>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        @else

            {{-- Empty Recruitment State --}}
            <div class="rounded-xl border border-dashed border-slate-300 bg-white p-8 text-center">

                <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-[#17365D]/10 text-[#17365D]">
                    —
                </div>

                <h3 class="mt-4 font-semibold text-[#17365D]">
                    Tidak ada rekrutmen yang sedang berjalan
                </h3>

                <p class="mx-auto mt-2 max-w-md text-sm leading-6 text-slate-500">
                    Belum ada lowongan yang berada dalam periode rekrutmen aktif hari ini.
                </p>

                <a
                    href="{{ route('lowongan.create') }}"
                    class="mt-5 inline-flex items-center rounded-lg bg-[#F15A24] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#D94E1F]"
                >
                    Buat Lowongan
                </a>

            </div>

        @endif

    </div>


    {{-- Quick Access --}}
    <div class="mt-8">

        <div class="mb-4">

            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#F15A24]">
                Akses Cepat
            </p>

            <h2 class="mt-1.5 text-lg font-bold text-[#17365D]">
                Kelola Karir ICBS
            </h2>

        </div>


        <div class="grid gap-4 md:grid-cols-2">

            {{-- Pendaftar --}}
            <a
                href="{{ route('admin.applications.index') }}"
                class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
            >

                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#17365D] text-sm font-bold text-white">
                    P
                </div>

                <h3 class="mt-4 font-semibold text-[#17365D]">
                    Data Pendaftar
                </h3>

                <p class="mt-1.5 text-sm leading-6 text-slate-500">
                    Lihat dan kelola seluruh data kandidat yang masuk.
                </p>

            </a>


            {{-- Lowongan --}}
            <a
                href="{{ route('lowongan.index') }}"
                class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
            >

                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#F15A24] text-sm font-bold text-white">
                    L
                </div>

                <h3 class="mt-4 font-semibold text-[#17365D]">
                    Kelola Lowongan
                </h3>

                <p class="mt-1.5 text-sm leading-6 text-slate-500">
                    Tambah, ubah, dan tutup lowongan pekerjaan ICBS.
                </p>

            </a>

        </div>

    </div>

@endsection