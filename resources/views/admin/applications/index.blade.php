@extends('admin.layouts.app')

@section('title', 'Data Pendaftar — Admin Karir ICBS')

@section('heading', 'Data Pendaftar')

@section('content')

    {{-- Header --}}
    <div class="mb-6 print:hidden">

        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#F15A24]">
            Admin Panel
        </p>

        <h2 class="mt-2 text-2xl font-bold text-[#17365D]">
            Data Pendaftar
        </h2>

        <p class="mt-2 text-sm leading-6 text-slate-500">
            Kelola dan lihat informasi kandidat yang telah mengirimkan
            lamaran melalui sistem Karir ICBS.
        </p>

    </div>

    {{-- List Pendaftar --}}
    <div
        id="candidate-list"
        class="w-full min-w-0 max-w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm print:hidden"
    >

        <div class="w-full min-w-0 max-w-full overflow-x-auto">

            <table class="w-full min-w-[1050px] table-fixed border-collapse text-left">

                <thead class="border-b border-slate-200 bg-slate-50">

                    <tr>

                        <th class="w-[4%] px-2 py-4 text-xs font-semibold text-slate-500">
                            No.
                        </th>

                        <th class="w-[7%] px-2 py-4 text-xs font-semibold text-slate-500">
                            Foto
                        </th>

                        <th class="w-[15%] px-2 py-4 text-xs font-semibold text-slate-500">
                            Nama
                        </th>

                        <th class="w-[17%] px-2 py-4 text-xs font-semibold text-slate-500">
                            Alamat
                        </th>

                        <th class="w-[10%] px-2 py-4 text-xs font-semibold text-slate-500">
                            Formasi
                        </th>

                        <th class="w-[12%] px-2 py-4 text-xs font-semibold text-slate-500">
                            Pendidikan
                        </th>

                        <th class="w-[13%] px-2 py-4 text-xs font-semibold text-slate-500">
                            Institusi Pendidikan
                        </th>

                        <th class="w-[12%] px-2 py-4 text-xs font-semibold text-slate-500">
                            Jurusan
                        </th>

                        <th class="w-[10%] px-2 py-4 text-xs font-semibold text-slate-500">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-slate-100">

                    @forelse ($applications as $application)

                        {{-- Baris Kandidat --}}
                        <tr
                            id="candidate-row-{{ $application->id }}"
                            class="align-middle transition hover:bg-slate-50"
                        >

                            {{-- No --}}
                            <td class="px-2 py-4 text-sm text-slate-500">
                                {{ $applications->firstItem() + $loop->index }}
                            </td>

                            {{-- Foto --}}
                            <td class="px-2 py-4">

                                @if ($application->foto_path)

                                    <img
                                        src="{{ asset('storage/' . $application->foto_path) }}"
                                        alt="Foto {{ $application->name }}"
                                        class="h-10 w-10 rounded-lg object-cover ring-1 ring-slate-200"
                                    >

                                @else

                                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-100 text-[9px] font-semibold text-slate-400">
                                        N/A
                                    </div>

                                @endif

                            </td>

                            {{-- Nama --}}
                            <td class="px-2 py-4">

                                <div class="min-w-0">

                                    <p class="break-words text-xs font-semibold leading-5 text-[#17365D] sm:text-sm">
                                        {{ $application->name }}
                                    </p>

                                    <p class="mt-1 break-all text-[9px] leading-4 text-slate-400">
                                        {{ $application->application_code }}
                                    </p>

                                </div>

                            </td>

                            {{-- Alamat --}}
                            <td class="px-2 py-4">

                                <p class="break-words text-xs leading-5 text-slate-600">
                                    {{ $application->alamat_ktp ?: '-' }}
                                </p>

                            </td>

                            {{-- Formasi --}}
                            <td class="px-2 py-4">

                                <p class="break-words text-xs leading-5 text-slate-600">
                                    {{ $application->formasi ?: '-' }}
                                </p>

                            </td>

                            {{-- Pendidikan --}}
                            <td class="px-2 py-4">

                                <p class="break-words text-xs leading-5 text-slate-600">
                                    {{ $application->pendidikan_terakhir ?: '-' }}
                                </p>

                            </td>

                            {{-- Institusi --}}
                            <td class="px-2 py-4">

                                <p class="break-words text-xs leading-5 text-slate-600">
                                    {{ $application->nama_institusi_pendidikan ?: '-' }}
                                </p>

                            </td>

                            {{-- Jurusan --}}
                            <td class="px-2 py-4">

                                <p class="break-words text-xs leading-5 text-slate-600">
                                    {{ $application->program_studi_pendidikan ?: '-' }}
                                </p>

                            </td>

                            {{-- Aksi --}}
                            <td class="px-2 py-4">

                                <button
                                    type="button"
                                    onclick="toggleCandidate({{ $application->id }})"
                                    data-candidate-button="{{ $application->id }}"
                                    class="inline-flex w-full items-center justify-center rounded-lg bg-[#17365D] px-2 py-2.5 text-[10px] font-semibold leading-4 text-white transition hover:bg-[#102A48] sm:text-[11px]"
                                >
                                    Lihat Selengkapnya
                                </button>

                            </td>

                        </tr>

                        {{-- Detail Kandidat --}}
                        <tr
                            id="candidate-detail-{{ $application->id }}"
                            class="hidden"
                        >

                            <td
                                colspan="9"
                                class="p-0"
                            >

                                <div class="w-full min-w-0 max-w-full bg-slate-50">

                                    {{-- Detail Header --}}
                                    <div class="border-b border-slate-200 bg-white px-4 py-5 sm:px-6">

                                        <div class="flex min-w-0 flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                                            <div class="min-w-0">

                                                <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#F15A24]">
                                                    Detail Kandidat
                                                </p>

                                                <h3 class="mt-1 break-words text-xl font-bold text-[#17365D]">
                                                    {{ $application->name }}
                                                </h3>

                                                <p class="mt-1 text-sm text-slate-400">
                                                    {{ $application->application_code }}
                                                </p>

                                            </div>

                                            {{-- Tombol --}}
                                            <div class="flex w-full flex-wrap gap-2 xl:w-auto">

                                                @if ($application->drive_file_url)

                                                    <a
                                                        href="{{ $application->drive_file_url }}"
                                                        target="_blank"
                                                        rel="noopener noreferrer"
                                                        class="inline-flex min-w-[100px] flex-1 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-[#17365D] transition hover:bg-slate-50 sm:flex-none"
                                                    >
                                                        Lihat Berkas
                                                    </a>

                                                @endif

                                                <button
                                                    type="button"
                                                    onclick="printCandidate({{ $application->id }})"
                                                    class="inline-flex min-w-[75px] flex-1 items-center justify-center rounded-xl bg-[#F15A24] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#D94D1D] sm:flex-none"
                                                >
                                                    Print
                                                </button>

                                                <button
                                                    type="button"
                                                    onclick="toggleCandidate({{ $application->id }})"
                                                    class="inline-flex min-w-[95px] flex-1 items-center justify-center rounded-xl bg-[#17365D] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#102A48] sm:flex-none"
                                                >
                                                    Tutup Detail
                                                </button>

                                            </div>

                                        </div>

                                    </div>

                                    {{-- Detail Content --}}
                                    <div class="w-full min-w-0 p-3 sm:p-5 lg:p-6">

                                        {{-- Data Pribadi --}}
                                        <section class="candidate-section w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                                            <div class="border-b border-slate-200 px-5 py-4">

                                                <h4 class="font-semibold text-[#17365D]">
                                                    Data Pribadi
                                                </h4>

                                            </div>

                                            {{-- Informasi --}}
                                            <div class="grid min-w-0 grid-cols-1 gap-6 p-5 lg:grid-cols-[minmax(0,1fr)_150px]">

                                                <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 sm:grid-cols-2">

                                                    <div class="min-w-0">

                                                        <p class="text-xs font-medium text-slate-400">
                                                            Nama Lengkap
                                                        </p>

                                                        <p class="mt-1 break-words text-sm font-semibold text-slate-700">
                                                            {{ $application->name ?: '-' }}
                                                        </p>

                                                    </div>

                                                    <div class="min-w-0">

                                                        <p class="text-xs font-medium text-slate-400">
                                                            Jenis Kelamin
                                                        </p>

                                                        <p class="mt-1 break-words text-sm text-slate-700">
                                                            {{ $application->jenis_kelamin ?: '-' }}
                                                        </p>

                                                    </div>

                                                    <div class="min-w-0">

                                                        <p class="text-xs font-medium text-slate-400">
                                                            Tempat, Tanggal Lahir
                                                        </p>

                                                        <p class="mt-1 break-words text-sm text-slate-700">
                                                            {{ $application->tempat_lahir ?: '-' }},
                                                            {{ $application->tanggal_lahir ? $application->tanggal_lahir->format('d F Y') : '-' }}
                                                        </p>

                                                    </div>

                                                    <div class="min-w-0">

                                                        <p class="text-xs font-medium text-slate-400">
                                                            Status Perkawinan
                                                        </p>

                                                        <p class="mt-1 break-words text-sm text-slate-700">
                                                            {{ $application->status_perkawinan ?: '-' }}
                                                        </p>

                                                    </div>

                                                    <div class="min-w-0">

                                                        <p class="text-xs font-medium text-slate-400">
                                                            Email
                                                        </p>

                                                        <p class="mt-1 break-all text-sm text-slate-700">
                                                            {{ $application->email ?: '-' }}
                                                        </p>

                                                    </div>

                                                    <div class="min-w-0">

                                                        <p class="text-xs font-medium text-slate-400">
                                                            No. HP
                                                        </p>

                                                        <p class="mt-1 break-words text-sm text-slate-700">
                                                            {{ $application->phone ?: '-' }}
                                                        </p>

                                                    </div>

                                                    <div class="min-w-0 sm:col-span-2">

                                                        <p class="text-xs font-medium text-slate-400">
                                                            Alamat KTP
                                                        </p>

                                                        <p class="mt-1 break-words text-sm leading-6 text-slate-700">
                                                            {{ $application->alamat_ktp ?: '-' }}
                                                        </p>

                                                    </div>

                                                    <div class="min-w-0">

                                                        <p class="text-xs font-medium text-slate-400">
                                                            Kota/Kabupaten Asal
                                                        </p>

                                                        <p class="mt-1 break-words text-sm text-slate-700">
                                                            {{ $application->kota_kabupaten_asal ?: '-' }}
                                                        </p>

                                                    </div>

                                                    <div class="min-w-0">

                                                        <p class="text-xs font-medium text-slate-400">
                                                            Alamat Saat Ini
                                                        </p>

                                                        <p class="mt-1 break-words text-sm leading-6 text-slate-700">
                                                            {{ $application->alamat_saat_ini ?: '-' }}
                                                        </p>

                                                    </div>

                                                </div>

                                                {{-- Foto --}}
                                                <div class="flex items-start justify-center lg:justify-end">

                                                    @if ($application->foto_path)

                                                        <div class="w-full max-w-[150px] overflow-hidden rounded-2xl border border-slate-200 bg-white">

                                                            <img
                                                                src="{{ asset('storage/' . $application->foto_path) }}"
                                                                alt="Foto {{ $application->name }}"
                                                                class="block aspect-[3/4] w-full object-contain"
                                                            >

                                                        </div>

                                                    @else

                                                        <div class="flex aspect-[3/4] w-full max-w-[150px] items-center justify-center rounded-2xl border border-slate-200 bg-slate-100 text-center text-xs font-medium text-slate-400">
                                                            Foto tidak tersedia
                                                        </div>

                                                    @endif

                                                </div>

                                            </div>

                                        </section>

                                        {{-- Data Lamaran --}}
                                        <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                                            <div class="border-b border-slate-200 px-5 py-4">

                                                <h4 class="font-semibold text-[#17365D]">
                                                    Data Lamaran
                                                </h4>

                                            </div>

                                            <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2">

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Kode Lamaran
                                                    </p>

                                                    <p class="mt-1 break-words text-sm font-semibold text-[#17365D]">
                                                        {{ $application->application_code ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Formasi
                                                    </p>

                                                    <p class="mt-1 break-words text-sm text-slate-700">
                                                        {{ $application->formasi ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Bidang Studi
                                                    </p>

                                                    <p class="mt-1 break-words text-sm text-slate-700">
                                                        {{ $application->bidang_studi ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Waktu Pengajuan
                                                    </p>

                                                    <p class="mt-1 break-words text-sm text-slate-700">
                                                        {{ $application->created_at ? $application->created_at->format('d F Y, H:i') : '-' }}
                                                    </p>

                                                </div>

                                            </div>

                                        </section>

                                        {{-- Pendidikan --}}
                                        <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                                            <div class="border-b border-slate-200 px-5 py-4">

                                                <h4 class="font-semibold text-[#17365D]">
                                                    Pendidikan
                                                </h4>

                                            </div>

                                            <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2">

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Pendidikan Terakhir
                                                    </p>

                                                    <p class="mt-1 break-words text-sm text-slate-700">
                                                        {{ $application->pendidikan_terakhir ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Institusi Pendidikan
                                                    </p>

                                                    <p class="mt-1 break-words text-sm text-slate-700">
                                                        {{ $application->nama_institusi_pendidikan ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Program Studi / Jurusan
                                                    </p>

                                                    <p class="mt-1 break-words text-sm text-slate-700">
                                                        {{ $application->program_studi_pendidikan ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        IPK
                                                    </p>

                                                    <p class="mt-1 text-sm text-slate-700">
                                                        {{ $application->ipk ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Tahun Penerbitan Ijazah
                                                    </p>

                                                    <p class="mt-1 text-sm text-slate-700">
                                                        {{ $application->tahun_penerbitan_ijazah ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Aktivitas Pendidikan
                                                    </p>

                                                    <p class="mt-1 break-words text-sm text-slate-700">
                                                        {{ $application->aktivitas_pendidikan ?: '-' }}
                                                    </p>

                                                </div>

                                            </div>

                                        </section>

                                        {{-- Kualifikasi --}}
                                        <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                                            <div class="border-b border-slate-200 px-5 py-4">

                                                <h4 class="font-semibold text-[#17365D]">
                                                    Kualifikasi & Rekrutmen
                                                </h4>

                                            </div>

                                            <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2">

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Rekrutmen di Instansi Lain
                                                    </p>

                                                    <p class="mt-1 break-words text-sm leading-6 text-slate-700">
                                                        {{ $application->rekrutmen_instansi_lain ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Merokok
                                                    </p>

                                                    <p class="mt-1 text-sm text-slate-700">
                                                        {{ $application->merokok ? 'Ya' : 'Tidak' }}
                                                    </p>

                                                </div>

                                            </div>

                                        </section>

                                        {{-- Komitmen --}}
                                        <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                                            <div class="border-b border-slate-200 px-5 py-4">

                                                <h4 class="font-semibold text-[#17365D]">
                                                    Komitmen
                                                </h4>

                                            </div>

                                            <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2">

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Masa Tugas
                                                    </p>

                                                    <p class="mt-1 break-words text-sm leading-6 text-slate-700">
                                                        {{ $application->komitmen_masa_tugas ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Tidak Mengikuti Seleksi Lain
                                                    </p>

                                                    <p class="mt-1 break-words text-sm leading-6 text-slate-700">
                                                        {{ $application->komitmen_tidak_mengikuti_seleksi_lain ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Kesediaan Menjadi Pembina Asrama
                                                    </p>

                                                    <p class="mt-1 break-words text-sm leading-6 text-slate-700">
                                                        {{ $application->kesediaan_pembina_asrama ?: '-' }}
                                                    </p>

                                                </div>

                                            </div>

                                        </section>

                                        {{-- Pengalaman & Prestasi --}}
                                        <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                                            <div class="border-b border-slate-200 px-5 py-4">

                                                <h4 class="font-semibold text-[#17365D]">
                                                    Pengalaman & Prestasi
                                                </h4>

                                            </div>

                                            <div class="space-y-5 p-5">

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Kursus / Pelatihan
                                                    </p>

                                                    <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                                        {{ $application->kursus_pelatihan ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Pengalaman Kerja
                                                    </p>

                                                    <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                                        {{ $application->pengalaman_kerja ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Pengalaman Organisasi
                                                    </p>

                                                    <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                                        {{ $application->pengalaman_organisasi ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Prestasi
                                                    </p>

                                                    <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                                        {{ $application->prestasi ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Alasan Bergabung
                                                    </p>

                                                    <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                                        {{ $application->alasan_bergabung ?: '-' }}
                                                    </p>

                                                </div>

                                            </div>

                                        </section>

                                        {{-- Bahasa & Sosial Media --}}
                                        <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                                            <div class="border-b border-slate-200 px-5 py-4">

                                                <h4 class="font-semibold text-[#17365D]">
                                                    Bahasa & Media Sosial
                                                </h4>

                                            </div>

                                            <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2">

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Bahasa Asing
                                                    </p>

                                                    <p class="mt-1 break-words text-sm leading-6 text-slate-700">

                                                        @if (is_array($application->bahasa_asing) && count($application->bahasa_asing))

                                                            {{ implode(', ', $application->bahasa_asing) }}

                                                        @else

                                                            -

                                                        @endif

                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Facebook
                                                    </p>

                                                    <p class="mt-1 break-all text-sm text-slate-700">
                                                        {{ $application->facebook ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Instagram
                                                    </p>

                                                    <p class="mt-1 break-all text-sm text-slate-700">
                                                        {{ $application->instagram ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        TikTok
                                                    </p>

                                                    <p class="mt-1 break-all text-sm text-slate-700">
                                                        {{ $application->tiktok ?: '-' }}
                                                    </p>

                                                </div>

                                            </div>

                                        </section>

                                        {{-- Informasi Tambahan --}}
                                        <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                                            <div class="border-b border-slate-200 px-5 py-4">

                                                <h4 class="font-semibold text-[#17365D]">
                                                    Informasi Tambahan
                                                </h4>

                                            </div>

                                            <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2">

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Riwayat Penyakit
                                                    </p>

                                                    <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                                        {{ $application->riwayat_penyakit ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Riwayat Kecelakaan
                                                    </p>

                                                    <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                                        {{ $application->riwayat_kecelakaan ?: '-' }}
                                                    </p>

                                                </div>

                                                <div class="min-w-0">

                                                    <p class="text-xs font-medium text-slate-400">
                                                        Kepemilikan Kendaraan
                                                    </p>

                                                    <p class="mt-1 break-words text-sm text-slate-700">
                                                        {{ $application->kepemilikan_kendaraan ?: '-' }}
                                                    </p>

                                                </div>

                                            </div>

                                        </section>

                                        {{-- Pernyataan --}}
                                        <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                                            <div class="border-b border-slate-200 px-5 py-4">

                                                <h4 class="font-semibold text-[#17365D]">
                                                    Pernyataan Kandidat
                                                </h4>

                                            </div>

                                            <div class="p-5">

                                                <div class="flex min-w-0 flex-col gap-3 rounded-xl bg-slate-50 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">

                                                    <p class="break-words text-sm leading-6 text-slate-600">
                                                        Kandidat menyatakan seluruh data yang diberikan benar.
                                                    </p>

                                                    @if ($application->pernyataan_kandidat)

                                                        <span class="w-fit shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-600">
                                                            Disetujui
                                                        </span>

                                                    @else

                                                        <span class="w-fit shrink-0 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">
                                                            Belum Disetujui
                                                        </span>

                                                    @endif

                                                </div>

                                            </div>

                                        </section>

                                        {{-- Detail Footer --}}
                                        <div class="mt-5 flex flex-col gap-2 border-t border-slate-200 pt-4 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">

                                            <span class="break-all">
                                                {{ $application->application_code }}
                                            </span>

                                            <span>
                                                Data kandidat — Karir ICBS
                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="9"
                                class="px-5 py-12 text-center"
                            >

                                <p class="font-semibold text-[#17365D]">
                                    Belum ada pendaftar
                                </p>

                                <p class="mt-2 text-sm text-slate-500">
                                    Data kandidat yang masuk akan tampil di halaman ini.
                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    {{-- Pagination --}}
    @if ($applications->hasPages())

        <div class="mt-5 print:hidden">
            {{ $applications->links() }}
        </div>

    @endif

    {{-- JavaScript --}}
    <script>

        /* Toggle Detail */
        function toggleCandidate(id) {

            const detail =
                document.getElementById(
                    'candidate-detail-' + id
                );

            const button =
                document.querySelector(
                    '[data-candidate-button="' + id + '"]'
                );

            if (!detail) {
                return;
            }

            const currentlyOpen =
                !detail.classList.contains('hidden');

            document
                .querySelectorAll(
                    '[id^="candidate-detail-"]'
                )
                .forEach(function (item) {

                    item.classList.add('hidden');

                });

            document
                .querySelectorAll(
                    '[data-candidate-button]'
                )
                .forEach(function (item) {

                    item.textContent =
                        'Lihat Selengkapnya';

                    item.classList.remove(
                        'bg-[#F15A24]',
                        'hover:bg-[#D94D1D]'
                    );

                    item.classList.add(
                        'bg-[#17365D]',
                        'hover:bg-[#102A48]'
                    );

                });

            if (!currentlyOpen) {

                detail.classList.remove('hidden');

                if (button) {

                    button.textContent =
                        'Tutup Detail';

                    button.classList.remove(
                        'bg-[#17365D]',
                        'hover:bg-[#102A48]'
                    );

                    button.classList.add(
                        'bg-[#F15A24]',
                        'hover:bg-[#D94D1D]'
                    );

                }

            }

        }

        /* Print */
        function printCandidate(id) {

            const detail =
                document.getElementById(
                    'candidate-detail-' + id
                );

            if (!detail) {
                return;
            }

            const detailContent =
                detail.querySelector(
                    ':scope > td > div'
                );

            if (!detailContent) {
                return;
            }

            const name =
                detail.querySelector('h3')
                    ?.textContent
                    .trim()
                    || 'Kandidat';

            const code =
                detail.querySelector('h3 + p')
                    ?.textContent
                    .trim()
                    || '';

            const clone =
                detailContent.cloneNode(true);

            clone
                .querySelectorAll('button, a')
                .forEach(function (element) {

                    element.remove();

                });

            const detailFooter =
                clone.querySelector(
                    '.candidate-section ~ div'
                );

            if (detailFooter) {
                detailFooter.remove();
            }

            const printableContent =
                clone.innerHTML;

            const printWindow =
                window.open(
                    '',
                    '_blank',
                    'width=1000,height=900'
                );

            if (!printWindow) {

                alert(
                    'Popup diblokir browser. Silakan izinkan popup untuk mencetak.'
                );

                return;

            }

            printWindow.document.open();

            printWindow.document.write(`

                <!DOCTYPE html>

                <html lang="id">

                <head>

                    <meta charset="UTF-8">

                    <meta
                        name="viewport"
                        content="width=device-width, initial-scale=1.0"
                    >

                    <title>
                        Data Kandidat - ${escapePrint(name)}
                    </title>

                    <style>

                        @page {
                            size: A4;
                            margin: 6mm;
                        }

                        * {
                            box-sizing: border-box;
                        }

                        html,
                        body {
                            margin: 0;
                            padding: 0;
                            background: #ffffff;
                        }

                        body {
                            color: #334155;
                            font-family:
                                Arial,
                                Helvetica,
                                sans-serif;
                            font-size: 10.5px;
                            line-height: 1.12;
                        }

                        .print-document {
                            width: 100%;
                        }

                        .print-header {
                            display: flex;
                            align-items: flex-start;
                            justify-content: space-between;
                            gap: 12px;
                            margin-bottom: 4px;
                            padding-bottom: 4px;
                            border-bottom: 2px solid #17365D;
                        }

                        .print-label {
                            color: #F15A24;
                            font-size: 7.5px;
                            font-weight: 700;
                            letter-spacing: 1.2px;
                            text-transform: uppercase;
                        }

                        .print-title {
                            margin-top: 0;
                            color: #17365D;
                            font-size: 15px;
                            font-weight: 700;
                        }

                        .print-name {
                            margin-top: 0;
                            color: #334155;
                            font-size: 10px;
                            font-weight: 700;
                        }

                        .print-code {
                            margin-top: 0;
                            color: #64748B;
                            font-size: 7.5px;
                        }

                        .print-date {
                            color: #64748B;
                            font-size: 7.5px;
                            line-height: 1.15;
                            text-align: right;
                        }

                        .candidate-section {
                            width: 100%;
                            margin-bottom: 2px;
                            overflow: hidden;
                            border: 1px solid #CBD5E1;
                            border-radius: 3px;
                            background: #ffffff;
                            page-break-inside: auto;
                            break-inside: auto;
                        }

                        .candidate-section > div:first-child {
                            padding: 2px 5px;
                            border-bottom: 1px solid #CBD5E1;
                            background: #F8FAFC;
                        }

                        .candidate-section h4 {
                            margin: 0;
                            color: #17365D;
                            font-size: 9px;
                            font-weight: 700;
                        }

                        .candidate-section > div:last-child {
                            padding: 3px 5px;
                        }

                        .candidate-section p {
                            margin: 0;
                        }

                        .candidate-section .text-xs {
                            color: #64748B;
                            font-size: 7.5px;
                            font-weight: 600;
                            line-height: 1.05;
                        }

                        .candidate-section .text-sm {
                            margin-top: 0;
                            color: #334155;
                            font-size: 10.2px;
                            line-height: 1.12;
                            overflow-wrap: anywhere;
                        }

                        .candidate-section .grid {
                            display: grid;
                            grid-template-columns:
                                minmax(0, 1fr)
                                minmax(0, 1fr);
                            gap: 2px 9px;
                        }

                        .candidate-section .sm\\:col-span-2 {
                            grid-column: 1 / -1;
                        }

                        .candidate-section:first-of-type > div:last-child {
                            display: grid;
                            grid-template-columns:
                                minmax(0, 1fr)
                                25mm;
                            gap: 8px;
                            align-items: start;
                        }

                        .candidate-section:first-of-type img {
                            display: block;
                            width: 25mm;
                            height: 33mm;
                            object-fit: contain;
                            border: 1px solid #CBD5E1;
                            border-radius: 3px;
                        }

                        .candidate-section:first-of-type .max-w-\\[150px\\] {
                            width: 25mm;
                            max-width: 25mm;
                        }

                        .candidate-section:first-of-type .aspect-\\[3\\/4\\] {
                            width: 25mm;
                            height: 33mm;
                        }

                        .candidate-section:first-of-type .grid {
                            min-width: 0;
                        }

                        .space-y-5 > :not([hidden]) ~ :not([hidden]) {
                            margin-top: 2px;
                        }

                        .gap-y-5 {
                            row-gap: 2px;
                        }

                        .gap-x-8 {
                            column-gap: 9px;
                        }

                        .gap-6 {
                            gap: 8px;
                        }

                        .p-5 {
                            padding: 3px 5px;
                        }

                        .px-5 {
                            padding-left: 5px;
                            padding-right: 5px;
                        }

                        .py-4 {
                            padding-top: 2px;
                            padding-bottom: 2px;
                        }

                        .mt-5 {
                            margin-top: 2px;
                        }

                        .mt-1 {
                            margin-top: 0;
                        }

                        .leading-6 {
                            line-height: 1.12;
                        }

                        .rounded-xl,
                        .rounded-2xl {
                            border-radius: 3px;
                        }

                        .bg-slate-50 {
                            background: #F8FAFC !important;
                        }

                        .bg-emerald-50 {
                            background: #ECFDF5 !important;
                        }

                        .text-emerald-600 {
                            color: #059669 !important;
                        }

                        .text-red-600 {
                            color: #DC2626 !important;
                        }

                        .print-footer {
                            display: flex;
                            align-items: center;
                            justify-content: space-between;
                            margin-top: 2px;
                            padding-top: 2px;
                            border-top: 1px solid #CBD5E1;
                            color: #94A3B8;
                            font-size: 6.5px;
                        }

                        .whitespace-pre-line {
                            white-space: pre-line;
                        }

                    </style>

                </head>

                <body>

                    <main class="print-document">

                        <header class="print-header">

                            <div>

                                <div class="print-label">
                                    Karir ICBS
                                </div>

                                <div class="print-title">
                                    DATA KANDIDAT
                                </div>

                                <div class="print-name">
                                    ${escapePrint(name)}
                                </div>

                                <div class="print-code">
                                    ${escapePrint(code)}
                                </div>

                            </div>

                            <div class="print-date">

                                Dicetak pada<br>

                                ${escapePrint(
                                    new Date().toLocaleString(
                                        'id-ID',
                                        {
                                            day: '2-digit',
                                            month: 'long',
                                            year: 'numeric',
                                            hour: '2-digit',
                                            minute: '2-digit'
                                        }
                                    )
                                )}

                            </div>

                        </header>

                        ${printableContent}

                        <footer class="print-footer">

                            <span>
                                Dokumen internal — Karir ICBS
                            </span>

                            <span>
                                ${escapePrint(code)}
                            </span>

                        </footer>

                    </main>

                </body>

                </html>

            `);

            printWindow.document.close();

            const images =
                printWindow.document.images;

            if (!images.length) {

                setTimeout(function () {

                    printWindow.focus();
                    printWindow.print();

                }, 250);

                return;

            }

            let loadedImages = 0;

            function imageLoaded() {

                loadedImages++;

                if (
                    loadedImages >=
                    images.length
                ) {

                    setTimeout(function () {

                        printWindow.focus();
                        printWindow.print();

                    }, 150);

                }

            }

            Array
                .from(images)
                .forEach(function (image) {

                    if (image.complete) {

                        imageLoaded();

                    } else {

                        image.onload =
                            imageLoaded;

                        image.onerror =
                            imageLoaded;

                    }

                });

        }

        /* Escape HTML */
        function escapePrint(value) {

            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');

        }

    </script>

    {{-- Responsive CSS --}}
    <style>

        #candidate-list {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        #candidate-list table {
            width: 100%;
            max-width: 100%;
            table-layout: fixed;
        }

        #candidate-list th,
        #candidate-list td {
            min-width: 0;
            overflow-wrap: anywhere;
        }

        #candidate-list td[colspan="9"] {
            width: 100%;
            max-width: 100%;
        }

        #candidate-list td[colspan="9"] > div {
            width: 100%;
            max-width: 100%;
            min-width: 0;
        }

        #candidate-list td[colspan="9"] p {
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        @media (min-width: 1536px) {

            #candidate-list th,
            #candidate-list td {
                padding-left: 0.6rem;
                padding-right: 0.6rem;
            }

        }

        @media (max-width: 1100px) {

            #candidate-list table {
                min-width: 1050px;
            }

        }

        @media (max-width: 767px) {

            #candidate-list table {
                min-width: 1050px;
            }

            #candidate-list td[colspan="9"] {
                white-space: normal;
            }

            #candidate-list td[colspan="9"] > div {
                white-space: normal;
            }

        }

    </style>

@endsection