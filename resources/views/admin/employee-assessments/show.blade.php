@extends('admin.layouts.app')

@section('title', 'Detail Asesmen — Admin Karir ICBS')
@section('heading', 'Detail Asesmen Pegawai')

@section('content')

@php
    $assessment = $employeeAssessment;

    $answers = [
        [
            'question' => 'Apakah Saudara/i akan melanjutkan masa kerja pada Semester Genap (Januari - Juni) TP 2026/2027 mendatang?',
            'answer' => $assessment->will_continue_working,
        ],
        [
            'question' => 'Sebutkan alasannya.',
            'answer' => $assessment->reason_not_continuing,
            'show' => $assessment->will_continue_working === 'TIDAK',
        ],
        [
            'question' => 'Apakah Saudara/i saat ini sedang atau akan (pada semester depan) melanjutkan studi di Perguruan Tinggi?',
            'answer' => $assessment->will_continue_study,
        ],
        [
            'question' => 'Jenjang pendidikan dan nama perguruan tinggi',
            'answer' => $assessment->study_details,
            'show' => $assessment->will_continue_study === 'YA',
        ],
        [
            'question' => 'Apakah Saudara/i sedang atau akan mengikuti tes seleksi CPNS, PPPK, BUMN, atau lowongan kerja pada instansi/lembaga lain dalam 1 tahun ke depan?',
            'answer' => $assessment->will_apply_elsewhere,
        ],
        [
            'question' => 'Instansi dan Formasi yang Ustadz/zah ambil',
            'answer' => $assessment->application_details,
            'show' => $assessment->will_apply_elsewhere === 'YA',
        ],
    ];
@endphp

<div class="mx-auto max-w-4xl space-y-6">

    <div class="flex flex-wrap items-center justify-between gap-3">

        <a
            href="{{ route('admin.employee-assessments.index') }}"
            class="text-sm font-semibold text-[#17365D] hover:underline"
        >
            ← Kembali ke daftar asesmen
        </a>

        <span class="text-xs text-slate-400">
            Diisi pada
            {{ $assessment->created_at?->format('d F Y, H:i') ?? '-' }}
        </span>

    </div>


    {{-- IDENTITAS --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">
            <p class="text-xs font-semibold uppercase tracking-wider text-[#F15A24]">
                Identitas Pegawai
            </p>

            <h2 class="mt-2 text-xl font-bold text-[#17365D]">
                {{ $assessment->employee_name }}
            </h2>
        </div>

        <div class="grid grid-cols-1 gap-5 p-6 sm:grid-cols-2">

            @foreach([
                'NIPIC' => $assessment->nipic,
                'Jenis Kelamin' => $assessment->gender,
                'Kelompok Jabatan' => $assessment->job_group,
                'Kompleks Penugasan' => $assessment->assigned_complex,
            ] as $label => $value)

                <div>
                    <p class="text-xs text-slate-400">{{ $label }}</p>
                    <p class="mt-1 text-sm font-semibold text-slate-700">
                        {{ $value ?: '-' }}
                    </p>
                </div>

            @endforeach

        </div>

    </section>


    {{-- JAWABAN --}}
    <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-100 px-6 py-5">
            <h2 class="font-bold text-[#17365D]">
                Jawaban Asesmen
            </h2>
        </div>

        <div class="divide-y divide-slate-100">

            @foreach($answers as $index => $item)

                @if(!isset($item['show']) || $item['show'])

                    <div class="space-y-3 px-6 py-5">

                        <p class="text-sm font-semibold leading-relaxed text-slate-700">
                            {{ $index + 1 }}. {{ $item['question'] }}
                        </p>

                        <div class="rounded-xl bg-slate-50 px-4 py-3">

                            <p class="whitespace-pre-line text-sm leading-relaxed text-slate-700">
                                {{ $item['answer'] ?: '-' }}
                            </p>

                        </div>

                    </div>

                @endif

            @endforeach

        </div>

    </section>


    {{-- PERNYATAAN --}}
    <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">

        <h2 class="font-bold text-[#17365D]">
            Pernyataan Pegawai
        </h2>

        <div class="mt-5 space-y-4">

            <div class="flex items-start gap-3">

                <span class="mt-0.5 text-emerald-600">
                    {{ $assessment->data_confirmed ? '✓' : '—' }}
                </span>

                <p class="text-sm leading-relaxed text-slate-600">
                    Saya telah membaca kembali setiap jawaban untuk memastikan kebenaran isiannya sesuai dengan pertanyaan dan kondisi saya saat ini.
                </p>

            </div>

            <div class="flex items-start gap-3">

                <span class="mt-0.5 text-emerald-600">
                    {{ $assessment->data_declaration_agreed ? '✓' : '—' }}
                </span>

                <p class="text-sm leading-relaxed text-slate-600">
                    Bismillah. Dengan ini saya menyatakan bahwa data yang saya isi benar adanya, dan jika ternyata di kemudian hari ditemukan kesalahan pada data ini baik yang disengaja ataupun tidak disengaja maka saya bersedia menerima sanksi dan risiko yang ditimbulkan karenanya.
                </p>

            </div>

        </div>

    </section>

</div>

@endsection