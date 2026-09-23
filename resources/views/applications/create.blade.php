@extends('layouts.app')

@section('title', 'Form Lamaran - Karir ICBS')

@section('content')

    <main class="relative min-h-screen overflow-hidden bg-[#F4F7FA] py-8 sm:py-12 lg:py-20">

        {{-- Background Doodles --}}
        <div class="pointer-events-none absolute inset-0 overflow-hidden">

            {{-- Doodle kiri atas --}}
            <svg
                class="absolute -left-16 top-10 h-64 w-64 text-[#17365D]/15"
                viewBox="0 0 200 200"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M40 120C65 95 75 55 115 45C145 38 165 55 155 80C145 105 105 110 85 135C70 154 50 155 40 140C35 133 35 126 40 120Z"
                    stroke="currentColor"
                    stroke-width="4"
                    stroke-linecap="round"
                />

                <path
                    d="M65 130C90 115 110 90 125 65"
                    stroke="currentColor"
                    stroke-width="3"
                    stroke-linecap="round"
                />

                <circle
                    cx="145"
                    cy="48"
                    r="6"
                    stroke="currentColor"
                    stroke-width="3"
                />
            </svg>

            {{-- Doodle kanan atas --}}
            <svg
                class="absolute -right-10 top-28 h-72 w-72 text-[#F15A24]/15"
                viewBox="0 0 240 240"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M50 145C70 125 85 115 105 118C125 121 130 145 150 145C170 145 175 115 195 105"
                    stroke="currentColor"
                    stroke-width="4"
                    stroke-linecap="round"
                />

                <path
                    d="M70 85C85 70 105 72 115 88C125 104 145 105 158 88"
                    stroke="currentColor"
                    stroke-width="4"
                    stroke-linecap="round"
                />

                <circle
                    cx="60"
                    cy="75"
                    r="8"
                    stroke="currentColor"
                    stroke-width="3"
                />

                <path
                    d="M175 55L182 68L197 70L186 80L189 95L175 88L161 95L164 80L153 70L168 68L175 55Z"
                    stroke="currentColor"
                    stroke-width="3"
                    stroke-linejoin="round"
                />
            </svg>

            {{-- Doodle kiri tengah --}}
            <svg
                class="absolute -left-16 top-[48%] h-60 w-60 text-[#F15A24]/15"
                viewBox="0 0 240 240"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <circle
                    cx="115"
                    cy="115"
                    r="55"
                    stroke="currentColor"
                    stroke-width="4"
                />

                <path
                    d="M115 75V115L140 130"
                    stroke="currentColor"
                    stroke-width="4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />

                <path
                    d="M75 165C90 180 110 185 130 182"
                    stroke="currentColor"
                    stroke-width="3"
                    stroke-linecap="round"
                />
            </svg>

            {{-- Doodle kanan tengah --}}
            <svg
                class="absolute -right-12 top-[52%] h-64 w-64 text-[#17365D]/15"
                viewBox="0 0 240 240"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M55 150C75 130 95 120 115 125C135 130 145 150 165 145C180 141 185 125 195 110"
                    stroke="currentColor"
                    stroke-width="4"
                    stroke-linecap="round"
                />

                <path
                    d="M70 85L85 70L100 85L115 70L130 85"
                    stroke="currentColor"
                    stroke-width="4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />

                <circle
                    cx="165"
                    cy="75"
                    r="10"
                    stroke="currentColor"
                    stroke-width="3"
                />
            </svg>

            {{-- Doodle kiri bawah --}}
            <svg
                class="absolute -left-12 bottom-10 h-72 w-72 text-[#F15A24]/15"
                viewBox="0 0 240 240"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <rect
                    x="50"
                    y="65"
                    width="115"
                    height="90"
                    rx="12"
                    stroke="currentColor"
                    stroke-width="4"
                />

                <path
                    d="M65 95H150M65 120H125"
                    stroke="currentColor"
                    stroke-width="4"
                    stroke-linecap="round"
                />

                <path
                    d="M90 155V180M125 155V180"
                    stroke="currentColor"
                    stroke-width="4"
                    stroke-linecap="round"
                />

                <circle
                    cx="178"
                    cy="65"
                    r="12"
                    stroke="currentColor"
                    stroke-width="3"
                />
            </svg>

            {{-- Doodle kanan bawah --}}
            <svg
                class="absolute -right-14 bottom-0 h-72 w-72 text-[#17365D]/15"
                viewBox="0 0 260 260"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M65 180C90 150 105 135 130 135C155 135 165 155 190 155"
                    stroke="currentColor"
                    stroke-width="4"
                    stroke-linecap="round"
                />

                <path
                    d="M85 105L105 85L125 105L145 85L165 105"
                    stroke="currentColor"
                    stroke-width="4"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                />

                <circle
                    cx="65"
                    cy="180"
                    r="7"
                    fill="currentColor"
                />

                <circle
                    cx="190"
                    cy="155"
                    r="7"
                    fill="currentColor"
                />

                <path
                    d="M185 65C190 55 205 55 210 65C215 75 205 85 197 92C189 85 180 75 185 65Z"
                    stroke="currentColor"
                    stroke-width="3"
                />
            </svg>

            {{-- Doodle kecil kiri --}}
            <svg
                class="absolute left-[7%] top-[30%] h-28 w-28 text-[#17365D]/15"
                viewBox="0 0 120 120"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M20 70C35 55 45 35 65 30C82 26 95 38 90 52C85 66 65 72 50 82"
                    stroke="currentColor"
                    stroke-width="3"
                    stroke-linecap="round"
                />

                <circle
                    cx="82"
                    cy="28"
                    r="5"
                    stroke="currentColor"
                    stroke-width="2"
                />
            </svg>

            {{-- Doodle kecil kanan --}}
            <svg
                class="absolute right-[7%] bottom-[28%] h-32 w-32 text-[#F15A24]/15"
                viewBox="0 0 130 130"
                fill="none"
                xmlns="http://www.w3.org/2000/svg"
            >
                <path
                    d="M25 80C45 65 50 40 70 35C88 31 103 45 96 60"
                    stroke="currentColor"
                    stroke-width="3"
                    stroke-linecap="round"
                />

                <path
                    d="M75 25L80 35L91 37L83 45L85 56L75 51L65 56L67 45L59 37L70 35L75 25Z"
                    stroke="currentColor"
                    stroke-width="2.5"
                    stroke-linejoin="round"
                />
            </svg>

            {{-- Titik dekoratif --}}
            <div class="absolute left-[12%] top-[38%] h-2 w-2 rounded-full bg-[#F15A24]/15"></div>
            <div class="absolute left-[15%] top-[41%] h-1.5 w-1.5 rounded-full bg-[#17365D]/15"></div>

            <div class="absolute right-[13%] top-[32%] h-2 w-2 rounded-full bg-[#F15A24]/15"></div>
            <div class="absolute right-[17%] top-[35%] h-1.5 w-1.5 rounded-full bg-[#17365D]/15"></div>

        </div>

        <div class="relative mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="relative mb-10 overflow-hidden rounded-2xl bg-[#021732] shadow-lg">

                <div class="grid min-h-[280px] items-center lg:grid-cols-[0.9fr_1.1fr]">

                    {{-- Logo --}}
                    <div class="flex items-center justify-center px-8 py-10 sm:px-12 lg:min-h-[280px] lg:border-r lg:border-white/15 lg:px-14">

                        <img
                            src="{{ asset('pictures/sdm.png') }}"
                            alt="Logo SDM ICBS"
                            class="h-28 w-auto object-contain sm:h-32 lg:h-36"
                        >

                    </div>

                    {{-- Header Content --}}
                    <div class="px-6 pb-12 text-center sm:px-10 lg:px-14 lg:py-12 lg:text-left">

                        <p class="mb-3 text-lg font-semibold uppercase tracking-widest text-[#F15A24] sm:text-xl lg:text-3xl">
                            Form Registrasi
                        </p>

                        <h1 class="text-3xl font-bold tracking-tight text-white sm:text-4xl lg:text-5xl">
                            Calon Pegawai ICBS
                        </h1>

                    </div>

                </div>

            </div>

            {{-- Success Message --}}
            @if (session('success'))
                <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 px-6 py-5 shadow-sm">

                    <div class="flex items-start gap-4">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-green-100 text-green-600">

                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M5 13l4 4L19 7"
                                />
                            </svg>

                        </div>

                        <div>

                            <h2 class="text-base font-semibold text-green-800">
                                Lamaran Berhasil Dikirim
                            </h2>

                            <p class="mt-1 text-sm leading-6 text-green-700">
                                {{ session('success') }}
                            </p>

                        </div>

                    </div>

                </div>
            @endif

            {{-- Error Message --}}
            @if (session('error'))
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-6 py-5 shadow-sm">

                    <div class="flex items-start gap-4">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">

                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 18L18 6M6 6L18 18"
                                />
                            </svg>

                        </div>

                        <div>

                            <h2 class="text-base font-semibold text-red-800">
                                Lamaran Belum Berhasil Dikirim
                            </h2>

                            <p class="mt-1 text-sm leading-6 text-red-700">
                                {{ session('error') }}
                            </p>

                        </div>

                    </div>

                </div>
            @endif

            {{-- Validation Error --}}
            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 px-6 py-5 shadow-sm">

                    <div class="flex items-start gap-4">

                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-red-100 text-red-600">

                            <svg
                                class="h-5 w-5"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="2"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M6 18L18 6M6 6L18 18"
                                />
                            </svg>

                        </div>

                        <div>

                            <h2 class="text-base font-semibold text-red-800">
                                Data Belum Lengkap
                            </h2>

                            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm leading-6 text-red-700">

                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach

                            </ul>

                        </div>

                    </div>

                </div>
            @endif

            {{-- Form Container --}}
            <form
                action="{{ route('applications.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="rounded-2xl bg-white p-6 shadow-sm ring-1 ring-slate-200 sm:p-8 lg:p-10"
            >

                @csrf

                <input
                    type="hidden"
                    id="job_posting_id"
                    name="job_posting_id"
                    value="{{ old('job_posting_id', $jobPostingId ?? '') }}"
                >

                {{-- Sections --}}
                @include('applications.sections.data-lamaran')
                @include('applications.sections.data-diri')
                @include('applications.sections.kualifikasi')
                @include('applications.sections.komitmen')
                @include('applications.sections.pengalaman')
                @include('applications.sections.bahasa-sosmed')
                @include('applications.sections.informasi-tambahan')
                @include('applications.sections.pernyataan-kandidat')
                @include('applications.sections.berkas')

                {{-- Submit --}}
                <div class="mt-12 border-t border-slate-200 pt-8">

                    <button
                        type="submit"
                        class="w-full rounded-xl bg-[#F15A24] px-6 py-3.5 text-sm font-semibold text-white shadow-sm transition hover:bg-[#d94d1c] focus:outline-none focus:ring-2 focus:ring-[#F15A24]/30 focus:ring-offset-2"
                    >
                        Kirim Lamaran
                    </button>

                    <p class="mt-3 text-center text-xs text-slate-500">
                        Pastikan seluruh data yang Anda masukkan sudah benar sebelum mengirim lamaran.
                    </p>

                </div>

            </form>

        </div>

    </main>

@endsection

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const formasi = document.getElementById('formasi');

        const bidangWrapper = document.getElementById('bidang-studi-wrapper');
        const bidangStudi = document.getElementById('bidang_studi');

        const bagianWrapper = document.getElementById('bagian-wrapper');
        const bagian = document.getElementById('bagian');

        const jobPostingId = document.getElementById('job_posting_id');

        if (!formasi) {
            return;
        }

        {{-- Data awal lowongan --}}
        const initialFormasi = formasi.value;
        const initialBidangStudi = bidangStudi ? bidangStudi.value : '';
        const initialBagian = bagian ? bagian.value : '';
        const initialJobPostingId = jobPostingId ? jobPostingId.value : '';

        function toggleSubgroup() {
            const isGuru = formasi.value === 'Guru Bidang Studi';
            const isKaryawan = formasi.value === 'Karyawan';

            if (bidangWrapper && bidangStudi) {
                bidangWrapper.classList.toggle('hidden', !isGuru);
                bidangStudi.disabled = !isGuru;
                bidangStudi.required = isGuru;

                if (!isGuru) {
                    bidangStudi.value = '';
                }
            }

            if (bagianWrapper && bagian) {
                bagianWrapper.classList.toggle('hidden', !isKaryawan);
                bagian.disabled = !isKaryawan;
                bagian.required = isKaryawan;

                if (!isKaryawan) {
                    bagian.value = '';
                }
            }
        }

        function syncJobPostingReference() {
            if (!initialJobPostingId || !jobPostingId) {
                return;
            }

            const formasiSesuai =
                formasi.value === initialFormasi;

            const bidangStudiSesuai =
                initialFormasi !== 'Guru Bidang Studi'
                || (
                    bidangStudi
                    && bidangStudi.value === initialBidangStudi
                );

            const bagianSesuai =
                initialFormasi !== 'Karyawan'
                || (
                    bagian
                    && bagian.value === initialBagian
                );

            if (
                formasiSesuai
                && bidangStudiSesuai
                && bagianSesuai
            ) {
                jobPostingId.value = initialJobPostingId;
            } else {
                jobPostingId.value = '';
            }
        }

        formasi.addEventListener('change', function () {
            toggleSubgroup();
            syncJobPostingReference();
        });

        if (bidangStudi) {
            bidangStudi.addEventListener('change', function () {
                syncJobPostingReference();
            });
        }

        if (bagian) {
            bagian.addEventListener('change', function () {
                syncJobPostingReference();
            });
        }

        toggleSubgroup();
        syncJobPostingReference();
    });
</script>