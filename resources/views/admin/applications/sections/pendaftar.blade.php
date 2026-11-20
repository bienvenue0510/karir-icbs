{{-- Header --}}
<div class="mb-6 print:hidden">

    <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#F15A24]">
        Admin Panel
    </p>

    <h2 class="mt-2 text-2xl font-bold text-[#17365D]">
        Data Pendaftar
    </h2>

    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
        Kelola dan lihat informasi kandidat yang telah mengirimkan
        lamaran melalui sistem Karir ICBS.
    </p>

</div>


{{-- Filter --}}
@php
    $filterLabels = [
        'formasi' => 'Formasi',
        'bidang_studi' => 'Bidang Studi',
        'bagian' => 'Bagian',
        'pendidikan_terakhir' => 'Pendidikan Terakhir',
        'kota_kabupaten_asal' => 'Kota / Kabupaten Asal',
        'jenis_kelamin' => 'Jenis Kelamin',
        'status_perkawinan' => 'Status Perkawinan',
        'aktivitas_pendidikan' => 'Aktivitas Pendidikan',
        'rekrutmen_instansi_lain' => 'Rekrutmen di Instansi Lain',
        'kesediaan_pembina_asrama' => 'Kesediaan Menjadi Pembina Asrama',
        'kepemilikan_kendaraan' => 'Kepemilikan Kendaraan',
    ];

    $hasActiveFilters =
        request()->filled('job_posting_id') ||
        request()->filled('formasi') ||
        request()->filled('bidang_studi') ||
        request()->filled('bagian') ||
        request()->filled('pendidikan_terakhir') ||
        request()->filled('kota_kabupaten_asal') ||
        request()->filled('jenis_kelamin') ||
        request()->filled('status_perkawinan') ||
        request()->filled('aktivitas_pendidikan') ||
        request()->filled('rekrutmen_instansi_lain') ||
        request()->filled('kesediaan_pembina_asrama') ||
        request()->filled('kepemilikan_kendaraan') ||
        request()->filled('tanggal_mulai') ||
        request()->filled('tanggal_akhir') ||
        request()->filled('periode') ||
        request()->filled('search');
@endphp

<div class="mb-5 print:hidden">

    <div class="flex flex-wrap items-center justify-between gap-3">

        <button
            type="button"
            onclick="toggleApplicationFilter()"
            id="filter-toggle-button"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-[#17365D] shadow-sm transition hover:border-[#17365D]/20 hover:bg-slate-50"
        >

            <svg
                class="h-4 w-4"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                viewBox="0 0 24 24"
            >
                <path
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    d="M3 4h18M6 12h12M10 20h4"
                />
            </svg>

            <span id="filter-toggle-text">
                Filter
            </span>

            @if ($hasActiveFilters)

                <span class="flex h-5 min-w-5 items-center justify-center rounded-full bg-[#F15A24] px-1.5 text-[10px] font-bold text-white">
                    Aktif
                </span>

            @endif

        </button>


        <div class="text-sm text-slate-400">

            <span class="font-semibold text-[#17365D]">
                {{ $applications->total() }}
            </span>

            pendaftar

        </div>

    </div>

    {{-- Filter Panel --}}
    <div
        id="application-filter-panel"
        class="hidden mt-3 overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm"
    >

        <form
            method="GET"
            action="{{ route('admin.applications.index') }}"
        >

                {{-- Tombol Aksi Filter Atas --}}
            <div class="flex justify-end gap-2 border-b border-slate-100 bg-slate-50 px-5 py-3 sm:px-6">

                <a
                    href="{{ route('admin.applications.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100"
                >
                    Reset
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-[#17365D] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#102A48]"
                >
                    Terapkan Filter
                </button>

            </div>
            
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">

                <div class="flex items-center justify-between gap-4">

                    <div>

                        <p class="text-sm font-bold text-[#17365D]">
                            Filter Pendaftar
                        </p>

                        <p class="mt-1 text-xs text-slate-400">
                            Kombinasikan filter untuk menemukan kandidat berdasarkan periode pendaftaran dan data formulir.
                        </p>

                    </div>

                    <button
                        type="button"
                        onclick="toggleApplicationFilter()"
                        class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-lg text-slate-400 transition hover:bg-slate-100 hover:text-slate-600"
                        aria-label="Tutup filter"
                    >
                        ×
                    </button>

                </div>

            </div>


            <div class="space-y-6 px-5 py-5">

                {{-- Pencarian --}}
                <div class="max-w-xl">

                    <label
                        for="filter-search"
                        class="mb-2 block text-xs font-semibold text-slate-600"
                    >
                        Pencarian Nama / Institusi Pendidikan
                    </label>

                    <input
                        type="text"
                        id="filter-search"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama kandidat atau institusi pendidikan..."
                        class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600 outline-none transition placeholder:text-slate-400 focus:border-[#17365D] focus:ring-2 focus:ring-[#17365D]/10"
                    >

                </div>

                <div class="border-t border-slate-100"></div>

                {{-- Periode Pendaftaran --}}
                <div>

                    <p class="mb-3 text-xs font-bold uppercase tracking-wide text-[#F15A24]">
                        Periode Pendaftaran
                    </p>

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:items-start">

                        {{-- Periode Cepat --}}
                        <div>
                            <label
                                for="filter-periode"
                                class="mb-2 block text-xs font-semibold text-slate-600"
                            >
                                Periode Cepat
                            </label>

                            <select
                                id="filter-periode"
                                name="periode"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600 outline-none transition focus:border-[#17365D] focus:ring-2 focus:ring-[#17365D]/10"
                            >
                                <option value="" @selected(!request('periode') && !request('tanggal_mulai') && !request('tanggal_akhir'))>
                                    Semua Periode
                                </option>
                                <option value="30_hari" @selected(request('periode') === '30_hari' && !request('tanggal_mulai') && !request('tanggal_akhir'))>
                                    30 Hari Terakhir
                                </option>
                                <option value="3_bulan" @selected(request('periode') === '3_bulan' && !request('tanggal_mulai') && !request('tanggal_akhir'))>
                                    3 Bulan Terakhir
                                </option>
                                <option value="6_bulan" @selected(request('periode') === '6_bulan' && !request('tanggal_mulai') && !request('tanggal_akhir'))>
                                    6 Bulan Terakhir
                                </option>
                                <option value="1_tahun" @selected(request('periode') === '1_tahun' && !request('tanggal_mulai') && !request('tanggal_akhir'))>
                                    1 Tahun Terakhir
                                </option>
                                <option value="custom" @selected(request('periode') === 'custom' || request('tanggal_mulai') || request('tanggal_akhir'))>
                                    Custom
                                </option>
                            </select>
                        </div>

                        {{-- Tanggal Mulai: tetap di samping Periode Cepat --}}
                        <div
                            id="custom-date-start-wrapper"
                            class="{{ request('periode') === 'custom' || request('tanggal_mulai') || request('tanggal_akhir') ? '' : 'hidden' }}"
                        >
                            <label
                                for="filter-tanggal-mulai"
                                class="mb-2 block text-xs font-semibold text-slate-600"
                            >
                                Tanggal Mulai
                            </label>
                            <input
                                type="date"
                                id="filter-tanggal-mulai"
                                name="tanggal_mulai"
                                value="{{ request('tanggal_mulai') }}"
                                {{ request('periode') === 'custom' || request('tanggal_mulai') || request('tanggal_akhir') ? '' : 'disabled' }}
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600 outline-none transition focus:border-[#17365D] focus:ring-2 focus:ring-[#17365D]/10"
                            >
                        </div>

                        {{-- Tanggal Akhir: tetap di samping Tanggal Mulai --}}
                        <div
                            id="custom-date-end-wrapper"
                            class="{{ request('periode') === 'custom' || request('tanggal_mulai') || request('tanggal_akhir') ? '' : 'hidden' }}"
                        >
                            <label
                                for="filter-tanggal-akhir"
                                class="mb-2 block text-xs font-semibold text-slate-600"
                            >
                                Tanggal Akhir
                            </label>
                            <input
                                type="date"
                                id="filter-tanggal-akhir"
                                name="tanggal_akhir"
                                value="{{ request('tanggal_akhir') }}"
                                {{ request('periode') === 'custom' || request('tanggal_mulai') || request('tanggal_akhir') ? '' : 'disabled' }}
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600 outline-none transition focus:border-[#17365D] focus:ring-2 focus:ring-[#17365D]/10"
                            >
                        </div>

                        {{-- Lowongan sedikit diturunkan agar sejajar dengan kontrol periode --}}
                        <div class="lg:pt-0">
                            <label
                                for="filter-job-posting"
                                class="mb-2 block text-xs font-semibold text-slate-600"
                            >
                                Lowongan / Periode Rekrutmen
                            </label>

                            <select
                                id="filter-job-posting"
                                name="job_posting_id"
                                class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600 outline-none transition focus:border-[#17365D] focus:ring-2 focus:ring-[#17365D]/10"
                            >
                                <option value="">Semua Lowongan</option>
                                @foreach ($jobPostings as $jobPosting)
                                    <option
                                        value="{{ $jobPosting->id }}"
                                        @selected(request('job_posting_id') == $jobPosting->id)
                                    >
                                        {{ $jobPosting->formasi }}
                                        @if ($jobPosting->bagian)
                                            — {{ $jobPosting->bagian }}
                                        @elseif ($jobPosting->bidang_studi)
                                            — {{ $jobPosting->bidang_studi }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>
                </div>

                <div class="border-t border-slate-100"></div>

                {{-- Filter Data Formulir --}}
                <div>

                    <p class="mb-3 text-xs font-bold uppercase tracking-wide text-[#F15A24]">
                        Data Kandidat
                    </p>

                    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

                        @foreach ($filterLabels as $field => $label)

                            <div>

                                <label
                                    for="filter-{{ $field }}"
                                    class="mb-2 block text-xs font-semibold text-slate-600"
                                >
                                    {{ $label }}
                                </label>

                                <select
                                    id="filter-{{ $field }}"
                                    name="{{ $field }}"
                                    class="w-full rounded-xl border border-slate-200 bg-white px-3 py-2.5 text-sm text-slate-600 outline-none transition focus:border-[#17365D] focus:ring-2 focus:ring-[#17365D]/10"
                                >

                                    <option value="">
                                        Semua {{ $label }}
                                    </option>

                                    @foreach (($filterOptions[$field] ?? []) as $option)

                                        <option
                                            value="{{ $option }}"
                                            @selected((string) request($field) === (string) $option)
                                        >
                                            {{ $option }}
                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        @endforeach




                    </div>

                </div>


                <div class="border-t border-slate-100"></div>




            </div>


            {{-- Filter Actions --}}
            <div class="flex flex-col-reverse gap-2 border-t border-slate-100 bg-slate-50 px-5 py-4 sm:flex-row sm:items-center sm:justify-end sm:px-6">

                <a
                    href="{{ route('admin.applications.index') }}"
                    class="inline-flex items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-100"
                >
                    Reset
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-xl bg-[#17365D] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#102A48]"
                >
                    Terapkan Filter
                </button>

            </div>

        </form>

    </div>

</div>


{{-- Selected Recruitment --}}
@if ($selectedJobPosting)

    <div class="mb-5 rounded-2xl border border-[#17365D]/10 bg-[#17365D]/5 px-5 py-4 print:hidden sm:px-6">

        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">

            <div>

                <p class="text-[10px] font-semibold uppercase tracking-[0.15em] text-[#F15A24]">
                    Periode Rekrutmen
                </p>

                <h3 class="mt-1 text-base font-bold text-[#17365D]">
                    {{ $selectedJobPosting->formasi }}

                    @if ($selectedJobPosting->bagian)
                        — {{ $selectedJobPosting->bagian }}
                    @elseif ($selectedJobPosting->bidang_studi)
                        — {{ $selectedJobPosting->bidang_studi }}
                    @endif
                </h3>

                <p class="mt-1 text-xs text-slate-500">

                    @if ($selectedJobPosting->opened_at)
                        {{ $selectedJobPosting->opened_at->format('d M Y') }}
                    @endif

                    @if ($selectedJobPosting->opened_at && $selectedJobPosting->closed_at)
                        —
                    @endif

                    @if ($selectedJobPosting->closed_at)
                        {{ $selectedJobPosting->closed_at->format('d M Y') }}
                    @endif

                </p>

            </div>


            <a
                href="{{ route('admin.applications.index') }}"
                class="inline-flex w-fit items-center rounded-lg border border-slate-200 bg-white px-3 py-2 text-xs font-semibold text-[#17365D] transition hover:bg-slate-50"
            >
                Lihat Semua Pelamar
            </a>

        </div>

    </div>

@endif


{{-- List Pendaftar --}}
<div
    id="candidate-list"
    class="w-full min-w-0 max-w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm print:hidden"
>

    <div class="w-full min-w-0 max-w-full overflow-x-auto">

        <table class="w-full min-w-[1180px] table-fixed border-collapse text-left">

            <thead class="border-b border-slate-200 bg-slate-50">

                <tr>

                    <th class="w-[4%] px-2 py-4 text-xs font-semibold text-slate-500">
                        No.
                    </th>

                    <th class="w-[6%] px-2 py-4 text-xs font-semibold text-slate-500">
                        Foto
                    </th>

                    <th class="w-[14%] px-2 py-4 text-xs font-semibold text-slate-500">
                        Nama
                    </th>

                    <th class="w-[14%] px-2 py-4 text-xs font-semibold text-slate-500">
                        Kota/Kabupaten Asal Pelamar
                    </th>

                    <th class="w-[9%] px-2 py-4 text-xs font-semibold text-slate-500">
                        Formasi
                    </th>

                    <th class="w-[10%] px-2 py-4 text-xs font-semibold text-slate-500">
                        Pendidikan
                    </th>

                    <th class="w-[11%] px-2 py-4 text-xs font-semibold text-slate-500">
                        Institusi Pendidikan
                    </th>

                    <th class="w-[10%] px-2 py-4 text-xs font-semibold text-slate-500">
                        Jurusan
                    </th>

                    <th class="w-[11%] px-2 py-4 text-xs font-semibold text-slate-500">
                        Tanggal Daftar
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
                        <td class="px-4 py-4">

                            <div class="min-w-0">

                                <p class="break-words text-xs font-semibold leading-5 text-[#17365D] sm:text-sm">
                                    {{ $application->name }}
                                </p>

                                <p class="mt-1 break-all text-[9px] leading-4 text-slate-400">
                                    {{ $application->application_code }}
                                </p>

                            </div>

                        </td>


                        {{-- Kota/Kabupaten Asal Pelamar --}}
                        <td class="px-2 py-4">

                            <p class="break-words text-xs leading-5 text-slate-600">
                                {{ $application->kota_kabupaten_asal ?: '-' }}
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


                        {{-- Tanggal Pendaftaran --}}
                        <td class="px-2 py-4">

                            <p class="text-xs font-semibold leading-5 text-[#17365D]">
                                {{ $application->created_at?->format('d M Y') ?? '-' }}
                            </p>

                            <p class="mt-1 text-[10px] leading-4 text-slate-400">
                                {{ $application->created_at?->format('H:i') ?? '' }} WIB
                            </p>

                        </td>


                        {{-- Aksi --}}
                        <td class="px-2 py-4">

                            <button
                                type="button"
                                onclick="toggleCandidate({{ $application->id }})"
                                data-candidate-button="{{ $application->id }}"
                                data-application-code="{{ $application->application_code }}"
                                data-formasi="{{ $application->formasi }}"
                                data-bidang-studi="{{ $application->bidang_studi }}"
                                data-bagian="{{ $application->bagian }}"
                                class="inline-flex w-full items-center justify-center rounded-lg bg-[#17365D] px-2 py-2.5 text-[10px] font-semibold leading-4 text-white transition hover:bg-[#102A48] sm:text-[11px]"
                            >
                                Lihat Selengkapnya
                            </button>

                        </td>

                    </tr>


                    @include(
                        'admin.applications.sections.detail-kandidat',
                        ['application' => $application]
                    )

                @empty

                    <tr>

                        <td
                            colspan="10"
                            class="px-5 py-12 text-center"
                        >

                            <p class="font-semibold text-[#17365D]">

                                @if ($hasActiveFilters)
                                    Tidak ada kandidat yang sesuai filter.
                                @else
                                    Belum ada pendaftar.
                                @endif

                            </p>

                            <p class="mt-2 text-sm text-slate-500">

                                @if ($hasActiveFilters)
                                    Coba ubah kombinasi filter atau reset filter untuk melihat data lainnya.
                                @else
                                    Data kandidat yang masuk akan tampil di halaman ini.
                                @endif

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

/* Toggle Filter */
function toggleApplicationFilter() {
    const panel = document.getElementById('application-filter-panel');
    const buttonText = document.getElementById('filter-toggle-text');

    if (!panel || !buttonText) return;

    const isHidden = panel.classList.contains('hidden');

    if (isHidden) {
        panel.classList.remove('hidden');
        buttonText.textContent = 'Tutup Filter';
    } else {
        panel.classList.add('hidden');
        buttonText.textContent = 'Filter';
    }
}


/* Periode Cepat dan Custom */
document.addEventListener('DOMContentLoaded', function () {
    const periode = document.getElementById('filter-periode');

    const tanggalMulai = document.getElementById('filter-tanggal-mulai');
    const tanggalAkhir = document.getElementById('filter-tanggal-akhir');

    const wrapperMulai = document.getElementById('custom-date-start-wrapper');
    const wrapperAkhir = document.getElementById('custom-date-end-wrapper');

    if (!periode || !tanggalMulai || !tanggalAkhir || !wrapperMulai || !wrapperAkhir) return;

    function tampilkanTanggalCustom(show) {
        wrapperMulai.classList.toggle('hidden', !show);
        wrapperAkhir.classList.toggle('hidden', !show);

        tanggalMulai.disabled = !show;
        tanggalAkhir.disabled = !show;
    }

    periode.addEventListener('change', function () {
        if (periode.value === 'custom') {
            tampilkanTanggalCustom(true);
            return;
        }

        tanggalMulai.value = '';
        tanggalAkhir.value = '';

        tampilkanTanggalCustom(false);
    });

    function ubahKeCustom() {
        periode.value = 'custom';
        tampilkanTanggalCustom(true);
    }

    tanggalMulai.addEventListener('change', ubahKeCustom);
    tanggalAkhir.addEventListener('change', ubahKeCustom);

    tampilkanTanggalCustom(periode.value === 'custom');
});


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


        clone
            .querySelectorAll('*')
            .forEach(function (element) {

                Array
                    .from(element.childNodes)
                    .forEach(function (node) {

                        if (
                            node.nodeType ===
                            Node.TEXT_NODE
                        ) {

                            if (
                                node.textContent
                                    .trim()
                                    .includes(
                                        document
                                            .querySelector(
                                                '[data-candidate-button="' +
                                                id +
                                                '"]'
                                            )
                                            ?.dataset
                                            .applicationCode
                                            || '__NO_CODE__'
                                    )
                            ) {

                                node.textContent =
                                    node.textContent.replace(
                                        document
                                            .querySelector(
                                                '[data-candidate-button="' +
                                                id +
                                                '"]'
                                            )
                                            ?.dataset
                                            .applicationCode
                                            || '',
                                        ''
                                    );

                            }

                        }

                    });

            });


        clone
            .querySelectorAll(
                'p, span, div, td, th'
            )
            .forEach(function (element) {

                if (
                    element.textContent
                        .trim()
                        .startsWith('Kode Lamaran')
                ) {

                    const parent =
                        element.closest(
                            '.grid > div'
                        );

                    if (parent) {
                        parent.remove();
                    }

                }

            });


        const formasi =
            document
                .querySelector(
                    '[data-candidate-button="' +
                    id +
                    '"]'
                )
                ?.dataset
                .formasi
                || '';

        const bidangStudi =
            document
                .querySelector(
                    '[data-candidate-button="' +
                    id +
                    '"]'
                )
                ?.dataset
                .bidangStudi
                || '';

        const bagian =
            document
                .querySelector(
                    '[data-candidate-button="' +
                    id +
                    '"]'
                )
                ?.dataset
                .bagian
                || '';


        const applicationSection =
            clone.querySelector(
                '.candidate-section'
            );

        if (applicationSection) {

            const sectionBody =
                applicationSection.querySelector(
                    ':scope > div:last-child'
                );

            if (sectionBody) {

                const existingGrid =
                    sectionBody.querySelector(
                        '.grid'
                    );

                if (existingGrid) {

                    existingGrid
                        .querySelectorAll(
                            '[data-print-application-field]'
                        )
                        .forEach(function (element) {

                            element.remove();

                        });


                    if (
                        formasi ===
                        'Guru Bidang Studi'
                        &&
                        bidangStudi
                    ) {

                        const wrapper =
                            document.createElement(
                                'div'
                            );

                        wrapper.dataset
                            .printApplicationField =
                            'true';

                        wrapper.innerHTML = `
                            <p class="text-xs">
                                Bidang Studi
                            </p>
                            <p class="text-sm">
                                ${escapePrint(bidangStudi)}
                            </p>
                        `;

                        existingGrid
                            .appendChild(wrapper);

                    } else if (
                        formasi === 'Karyawan'
                        &&
                        bagian
                    ) {

                        const wrapper =
                            document.createElement(
                                'div'
                            );

                        wrapper.dataset
                            .printApplicationField =
                            'true';

                        wrapper.innerHTML = `
                            <p class="text-xs">
                                Bagian
                            </p>
                            <p class="text-sm">
                                ${escapePrint(bagian)}
                            </p>
                        `;

                        existingGrid
                            .appendChild(wrapper);

                    }

                }

            }

        }


        // Buang field yang kosong atau hanya berisi tanda "-" agar
        // bagian berikutnya otomatis naik dan tidak menyisakan ruang kosong.
        clone.querySelectorAll('.candidate-section').forEach(function (section) {

            const content = section.querySelector(':scope > div:last-child');
            if (!content) return;

            content.querySelectorAll('.grid > div, .space-y-5 > div').forEach(function (field) {
                // Foto tidak termasuk field teks.
                if (field.querySelector('img')) return;

                const value = field.querySelector(':scope > .text-sm');
                if (!value) return;

                const text = value.textContent.replace(/\s+/g, ' ').trim();
                if (!text || text === '-') field.remove();
            });

            const remainingValues = content.querySelectorAll('.text-sm');
            const hasPhoto = !!content.querySelector('img');
            const hasStatement = section.querySelector('h4')?.textContent.trim() === 'Pernyataan Kandidat';

            if (remainingValues.length === 0 && !hasPhoto && !hasStatement) {
                section.remove();
            }
        });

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
                        margin: 9mm 10mm;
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
                        max-width: 190mm;
                        margin: 0 auto;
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
                        margin: 0 0 2px 0;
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
                        padding: 3px 6px;
                    }

                    .candidate-section,
                    .candidate-section > div,
                    .candidate-section .grid > div,
                    .candidate-section .space-y-5 > div {
                        min-height: 0 !important;
                        height: auto !important;
                    }

                    .candidate-section .space-y-5 > :not([hidden]) ~ :not([hidden]) {
                        margin-top: 2px !important;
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
                            Dokumen internal Khusus SDM — Karir ICBS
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

    #candidate-list td[colspan="10"] {
        width: 100%;
        max-width: 100%;
    }

    #candidate-list td[colspan="10"] > div {
        width: 100%;
        max-width: 100%;
        min-width: 0;
    }

    #candidate-list td[colspan="10"] p {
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
            min-width: 1180px;
        }

    }

    @media (max-width: 767px) {

        #candidate-list table {
            min-width: 1180px;
        }

        #candidate-list td[colspan="10"] {
            white-space: normal;
        }

        #candidate-list td[colspan="10"] > div {
            white-space: normal;
        }

    }

</style>