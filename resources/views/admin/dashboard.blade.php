@extends('admin.layouts.app')

@section('title', 'Dashboard — Admin Karir ICBS')

@section('heading', 'Dashboard')

@section('content')

    {{-- Welcome --}}
    <div class="relative overflow-hidden rounded-2xl bg-[#17365D] p-6 shadow-sm sm:p-8">

        {{-- Decorative Doodles --}}
        <div class="pointer-events-none absolute -right-10 -top-10 h-32 w-32 rounded-full border-2 border-white/10"></div>

        <div class="pointer-events-none absolute right-24 top-8 h-8 w-8 rotate-45 border border-[#F15A24]/30"></div>

        <div class="pointer-events-none absolute right-12 bottom-8 h-3 w-3 rounded-full bg-[#F15A24]/50"></div>

        <div class="relative z-10">

            <p class="text-sm font-medium text-[#F15A24]">
                Selamat datang kembali
            </p>

            <h2 class="mt-2 text-2xl font-bold text-white sm:text-3xl">
                {{ auth()->user()->name }}
            </h2>

            <p class="mt-3 max-w-2xl text-sm leading-6 text-white/60">
                Kelola data pendaftar, lowongan, serta profil dan budaya kerja
                ICBS melalui panel administrasi ini.
            </p>

        </div>

    </div>


    {{-- Statistics --}}
    <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">

        {{-- Total Pendaftar --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <p class="text-sm font-medium text-slate-500">
                Total Pendaftar
            </p>

            <p class="mt-3 text-3xl font-bold text-[#17365D]">
                {{ $totalPendaftar }}
            </p>

            <p class="mt-2 text-xs text-slate-400">
                Semua data pendaftar
            </p>

        </div>


        {{-- Pendaftar Baru --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <p class="text-sm font-medium text-slate-500">
                Pendaftar Baru
            </p>

            <p class="mt-3 text-3xl font-bold text-[#F15A24]">
                {{ $pendaftarBaru }}
            </p>

            <p class="mt-2 text-xs text-slate-400">
                Pendaftar yang masuk hari ini
            </p>

        </div>


        {{-- Lowongan Aktif --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <p class="text-sm font-medium text-slate-500">
                Lowongan Aktif
            </p>

            <p class="mt-3 text-3xl font-bold text-[#17365D]">
                {{ $lowonganAktif }}
            </p>

            <p class="mt-2 text-xs text-slate-400">
                Lowongan yang sedang dibuka
            </p>

        </div>


        {{-- Budaya Kerja --}}
        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

            <p class="text-sm font-medium text-slate-500">
                Budaya Kerja
            </p>

            <p class="mt-3 text-3xl font-bold text-[#F15A24]">
                4
            </p>

            <p class="mt-2 text-xs text-slate-400">
                Nilai utama ICBS
            </p>

        </div>

    </div>


    {{-- Quick Access --}}
    <div class="mt-8">

        <div class="mb-5">

            <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#F15A24]">
                Akses Cepat
            </p>

            <h2 class="mt-2 text-xl font-bold text-[#17365D]">
                Kelola Karir ICBS
            </h2>

        </div>


        <div class="grid gap-5 md:grid-cols-3">

            {{-- Pendaftar --}}
            <a
                href="{{ route('admin.applications.index') }}"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
            >

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#17365D] text-sm font-bold text-white">
                    P
                </div>

                <h3 class="mt-5 font-semibold text-[#17365D]">
                    Data Pendaftar
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Lihat dan kelola seluruh data kandidat yang masuk.
                </p>

            </a>


            {{-- Lowongan --}}
            <a
                href="{{ route('lowongan.index') }}"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
            >

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#F15A24] text-sm font-bold text-white">
                    L
                </div>

                <h3 class="mt-5 font-semibold text-[#17365D]">
                    Kelola Lowongan
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Tambah, ubah, dan tutup lowongan pekerjaan ICBS.
                </p>

            </a>


            {{-- Profil & Budaya --}}
            <a
                href="#"
                class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
            >

                <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#17365D] text-sm font-bold text-white">
                    B
                </div>

                <h3 class="mt-5 font-semibold text-[#17365D]">
                    Profil & Budaya Kerja
                </h3>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Kelola nilai dan galeri aktivitas budaya kerja ICBS.
                </p>

            </a>

        </div>

    </div>

@endsection