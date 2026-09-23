@extends('admin.layouts.app')

@section('title', 'Lowongan — Admin Karir ICBS')

@section('heading', 'Lowongan')

@section('content')

    <div class="space-y-6">

        {{-- Header --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <p class="text-sm text-slate-500">
                    Kelola formasi dan informasi lowongan yang tersedia.
                </p>
            </div>

            <a
                href="{{ route('lowongan.create') }}"
                class="inline-flex items-center justify-center rounded-xl bg-[#17365D] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#0f2948]"
            >
                + Tambah Lowongan
            </a>

        </div>


        {{-- Success Message --}}
        @if (session('success'))

            <div class="rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                {{ session('success') }}
            </div>

        @endif


        {{-- Validation Error --}}
        @if ($errors->any())

            <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

                <ul class="list-disc space-y-1 pl-5">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif


        {{-- Job List --}}
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

            <div class="overflow-x-auto">

                <table class="min-w-full divide-y divide-slate-200">

                    <thead class="bg-slate-50">

                        <tr>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                No.
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Formasi
                            </th>

                            <th class="px-6 py-4 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Deskripsi
                            </th>

                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Pendaftar
                            </th>

                            <th class="px-6 py-4 text-center text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Status
                            </th>

                            <th class="px-6 py-4 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @forelse ($jobPostings as $jobPosting)

                            <tr class="transition hover:bg-slate-50">

                                <td class="whitespace-nowrap px-6 py-5 text-sm text-slate-500">
                                    {{ $jobPostings->firstItem() + $loop->index }}
                                </td>

                                <td class="px-6 py-5">

                                    <div class="font-semibold text-[#17365D]">
                                        {{ $jobPosting->formasi }}
                                    </div>

                                    @if ($jobPosting->bagian)

                                        <div class="mt-1 text-sm font-medium text-[#F15A24]">
                                            {{ $jobPosting->bagian }}
                                        </div>

                                    @endif

                                </td>

                                <td class="max-w-xl px-6 py-5">

                                    <p class="line-clamp-2 text-sm leading-6 text-slate-500">
                                        {{ $jobPosting->deskripsi }}
                                    </p>

                                </td>

                                <td class="whitespace-nowrap px-6 py-5 text-center">

                                    <div class="inline-flex min-w-[64px] flex-col items-center rounded-xl bg-[#17365D]/5 px-3 py-2">

                                        <span class="text-lg font-bold text-[#17365D]">
                                            {{ $jobPosting->applications_count }}
                                        </span>

                                        <span class="text-[10px] font-semibold uppercase tracking-wide text-slate-400">
                                            Pendaftar
                                        </span>

                                    </div>

                                </td>

                                <td class="whitespace-nowrap px-6 py-5 text-center">

                                    @if ($jobPosting->is_active)

                                        <span class="inline-flex rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-700">
                                            Dibuka
                                        </span>

                                    @else

                                        <span class="inline-flex rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-500">
                                            Ditutup
                                        </span>

                                    @endif

                                </td>

                                <td class="whitespace-nowrap px-6 py-5">

                                    <div class="flex items-center justify-end gap-2">

                                        <a
                                            href="{{ route('lowongan.edit', $jobPosting) }}"
                                            class="rounded-lg border border-slate-200 px-3 py-2 text-xs font-semibold text-[#17365D] transition hover:bg-slate-50"
                                        >
                                            Edit
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('lowongan.destroy', $jobPosting) }}"
                                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus lowongan {{ addslashes($jobPosting->formasi) }}?');"
                                        >

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50"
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
                                    colspan="6"
                                    class="px-6 py-12 text-center"
                                >

                                    <div class="text-sm font-semibold text-[#17365D]">
                                        Belum ada lowongan
                                    </div>

                                    <p class="mt-2 text-sm text-slate-500">
                                        Tambahkan lowongan pertama untuk ditampilkan di website.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            @if ($jobPostings->hasPages())

                <div class="border-t border-slate-100 px-6 py-4">
                    {{ $jobPostings->links() }}
                </div>

            @endif

        </div>

    </div>

@endsection