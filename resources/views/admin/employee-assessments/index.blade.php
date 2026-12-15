@extends('admin.layouts.app')

@section('title', 'Asesmen Pegawai — Admin Karir ICBS')
@section('heading', 'Asesmen Pegawai')

@section('content')

@php
    $hasActiveFilter = request()->filled('search')
        || request()->filled('complex')
        || request()->filled('date_from')
        || request()->filled('date_to')
        || request()->filled('assessment_type');
@endphp

<div class="space-y-6">

    @if(session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    {{-- STATISTIK --}}
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        @foreach([
            ['Total Pegawai Aktif', $totalEmployees],
            ['Sudah Mengisi', $totalSubmitted],
            ['Belum Mengisi', $totalNotSubmitted],
            ['Partisipasi', $participation . '%'],
        ] as [$label, $value])

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <p class="text-sm text-slate-500">{{ $label }}</p>

                <p class="mt-3 text-2xl font-bold text-[#17365D]">
                    {{ $value }}
                </p>
            </div>

        @endforeach

    </div>


    {{-- HEADER DAFTAR DAN KONTROL --}}
    <div class="flex flex-wrap items-center justify-between gap-3">

        <div>
            <h2 class="font-bold text-[#17365D]">
                Riwayat Pengisian Asesmen
            </h2>

            <p class="mt-1 text-xs text-slate-400">
                Daftar seluruh formulir asesmen yang telah dikirim.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2">

            {{-- STATUS FILTER --}}
            @if($hasActiveFilter)

                <span class="inline-flex items-center gap-1.5 rounded-lg bg-orange-50 px-3 py-2 text-xs font-semibold text-[#F15A24]">
                    <span class="h-2 w-2 rounded-full bg-[#F15A24]"></span>
                    Filter: Aktif
                </span>

            @endif


            {{-- EXPORT EXCEL --}}
            <a
                href="{{ route('admin.employee-assessments.export', request()->query()) }}"
                class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-700"
            >
                <svg xmlns="http://www.w3.org/2000/svg"
                    width="17"
                    height="17"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                    <path d="M14 2v6h6"/>
                    <path d="m8 13 3 4"/>
                    <path d="m11 13-3 4"/>
                    <path d="M14 15h3"/>

                </svg>

                Export Excel
            </a>


            {{-- TOGGLE FILTER --}}
            <button
                type="button"
                id="toggleFilter"
                aria-expanded="false"
                aria-controls="filterPanel"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-[#17365D] hover:text-[#17365D]"
            >

                <svg xmlns="http://www.w3.org/2000/svg"
                    width="17"
                    height="17"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M4 21v-7"/>
                    <path d="M4 10V3"/>
                    <path d="M12 21v-9"/>
                    <path d="M12 8V3"/>
                    <path d="M20 21v-5"/>
                    <path d="M20 12V3"/>
                    <path d="M2 14h4"/>
                    <path d="M10 8h4"/>
                    <path d="M18 16h4"/>

                </svg>

                Filter

            </button>

        </div>

    </div>


    {{-- PANEL FILTER --}}
    <div
        id="filterPanel"
        class="hidden rounded-2xl border border-slate-200 bg-white p-5 shadow-sm"
    >

        <form
            method="GET"
            action="{{ route('admin.employee-assessments.index') }}"
            class="space-y-4"
        >

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-4">


                {{-- JENIS ASESMEN --}}
                <div>

                    <label class="mb-2 block text-xs font-semibold text-slate-600">
                        Jenis Asesmen
                    </label>

                    <select
                        name="assessment_type"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#17365D]"
                    >

                        <option value="">
                            Semua Jenis Asesmen
                        </option>

                        <option
                            value="employee"
                            @selected(request('assessment_type') === 'employee')
                        >
                            Asesmen Pegawai
                        </option>

                    </select>

                </div>


                {{-- PENCARIAN --}}
                <div>

                    <label class="mb-2 block text-xs font-semibold text-slate-600">
                        Pencarian
                    </label>

                    <input
                        type="text"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Nama atau NIPIC..."
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#17365D]"
                    >

                </div>


                {{-- KOMPLEKS --}}
                <div>

                    <label class="mb-2 block text-xs font-semibold text-slate-600">
                        Kompleks
                    </label>

                    <select
                        name="complex"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none focus:border-[#17365D]"
                    >

                        <option value="">
                            Semua Kompleks
                        </option>

                        @foreach($complexes as $complex)

                            <option
                                value="{{ $complex }}"
                                @selected(request('complex') === $complex)
                            >
                                {{ $complex }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- RENTANG TANGGAL --}}
                <div>

                    <label class="mb-2 block text-xs font-semibold text-slate-600">
                        Rentang Tanggal Pengisian
                    </label>

                    <div class="grid grid-cols-2 gap-2">

                        <div>
                            <input
                                type="date"
                                name="date_from"
                                value="{{ request('date_from') }}"
                                title="Dari tanggal"
                                class="min-w-0 w-full rounded-xl border border-slate-200 px-3 py-3 text-xs outline-none focus:border-[#17365D]"
                            >

                            <p class="mt-1 text-xs text-slate-400">
                                Dari tanggal
                            </p>
                        </div>

                        <div>
                            <input
                                type="date"
                                name="date_to"
                                value="{{ request('date_to') }}"
                                min="{{ request('date_from') }}"
                                title="Sampai tanggal"
                                class="min-w-0 w-full rounded-xl border border-slate-200 px-3 py-3 text-xs outline-none focus:border-[#17365D]"
                            >

                            <p class="mt-1 text-xs text-slate-400">
                                Sampai tanggal
                            </p>
                        </div>

                    </div>

                </div>

            </div>


            {{-- TOMBOL FILTER --}}
            <div class="flex flex-wrap justify-end gap-2 border-t border-slate-100 pt-4">

                <a
                    href="{{ route('admin.employee-assessments.index') }}"
                    class="rounded-xl border border-slate-200 px-4 py-2.5 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                >
                    Reset Filter
                </a>

                <button
                    type="submit"
                    class="rounded-xl bg-[#17365D] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#102945]"
                >
                    Terapkan Filter
                </button>

            </div>

        </form>

    </div>


    {{-- TABEL ASESMEN --}}
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="overflow-x-auto">

            <table class="w-full min-w-[850px] text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">

                    <tr>

                        <th class="px-5 py-4">No.</th>
                        <th class="px-5 py-4">Nama Pegawai</th>
                        <th class="px-5 py-4">NIPIC</th>
                        <th class="px-5 py-4">Kompleks</th>
                        <th class="px-5 py-4">Kelompok Jabatan</th>
                        <th class="px-5 py-4">Tanggal Pengisian</th>
                        <th class="px-5 py-4 text-right">Aksi</th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-slate-100">

                    @forelse($assessments as $assessment)

                        <tr class="hover:bg-slate-50">

                            <td class="px-5 py-4 text-slate-400">
                                {{ $assessments->firstItem() + $loop->index }}
                            </td>

                            <td class="px-5 py-4 font-semibold text-slate-700">
                                {{ $assessment->employee_name }}
                            </td>

                            <td class="px-5 py-4 text-slate-500">
                                {{ $assessment->nipic ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-500">
                                {{ $assessment->assigned_complex ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-500">
                                {{ $assessment->job_group ?: '-' }}
                            </td>

                            <td class="px-5 py-4 text-slate-500">
                                {{ $assessment->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">

                                    <a
                                        href="{{ route('admin.employee-assessments.show', $assessment) }}"
                                        class="inline-flex rounded-lg bg-[#17365D]/5 px-3 py-2 text-xs font-semibold text-[#17365D] hover:bg-[#17365D]/10"
                                    >
                                        Lihat Detail
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('admin.employee-assessments.destroy', $assessment) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus hasil asesmen atas nama {{ addslashes($assessment->employee_name) }}? Data jawaban yang dihapus tidak dapat dikembalikan.')"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="inline-flex rounded-lg bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100"
                                        >
                                        Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="px-5 py-12 text-center text-slate-400"
                            >
                                Belum ada data asesmen yang ditemukan.
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>


        {{-- PAGINATION --}}
        <div class="border-t border-slate-100 px-5 py-4">
            {{ $assessments->links() }}
        </div>

    </div>

</div>


{{-- SCRIPT FILTER --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const toggleButton = document.getElementById('toggleFilter');
        const filterPanel = document.getElementById('filterPanel');

        if (!toggleButton || !filterPanel) {
            return;
        }

        // Buka dan tutup panel filter
        toggleButton.addEventListener('click', function () {

            const isHidden = filterPanel.classList.toggle('hidden');

            toggleButton.setAttribute(
                'aria-expanded',
                String(!isHidden)
            );

        });


        // Validasi rentang tanggal
        const dateFrom = document.querySelector('input[name="date_from"]');
        const dateTo = document.querySelector('input[name="date_to"]');

        if (dateFrom && dateTo) {

            dateFrom.addEventListener('change', function () {

                dateTo.min = this.value;

                if (dateTo.value && dateTo.value < this.value) {
                    dateTo.value = '';
                }

            });

        }

    });
</script>

@endsection