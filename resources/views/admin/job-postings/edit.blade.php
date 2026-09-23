@extends('admin.layouts.app')

@section('title', 'Edit Lowongan — Admin Karir ICBS')

@section('heading', 'Edit Lowongan')

@section('content')

    <div class="mx-auto max-w-4xl">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            {{-- Header --}}
            <div class="mb-8 border-b border-slate-200 pb-6">

                <h2 class="text-xl font-bold text-[#17365D]">
                    Edit Lowongan
                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Perbarui informasi lowongan yang dipilih.
                </p>

            </div>


            {{-- Form --}}
            <form
                method="POST"
                action="{{ route('lowongan.update', ['lowongan' => $jobPosting]) }}"
                class="space-y-6"
            >

                @csrf
                @method('PUT')


                {{-- Formasi --}}
                <div>

                    <label
                        for="formasi"
                        class="block text-sm font-medium text-slate-700"
                    >
                        Formasi
                        <span class="text-[#F15A24]">*</span>
                    </label>

                    <select
                        id="formasi"
                        name="formasi"
                        required
                        class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
                    >

                        <option value="">
                            Pilih formasi
                        </option>

                        @foreach ($formasiOptions as $formasi)

                            <option
                                value="{{ $formasi }}"
                                @selected(old('formasi', $jobPosting->formasi) === $formasi)
                            >
                                {{ $formasi }}
                            </option>

                        @endforeach

                    </select>

                    @error('formasi')

                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- Bidang Studi --}}
                <div
                    id="bidang-studi-wrapper"
                    class="{{ old('formasi', $jobPosting->formasi) === 'Guru Bidang Studi' ? '' : 'hidden' }}"
                >

                    <label
                        for="bidang-studi-select"
                        class="block text-sm font-medium text-slate-700"
                    >
                        Bidang Studi
                        <span class="text-[#F15A24]">*</span>
                    </label>

                    <select
                        id="bidang-studi-select"
                        class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
                    >

                        <option value="">
                            Pilih bidang studi
                        </option>

                        @foreach ($bidangStudiOptions as $bidangStudi)

                            <option
                                value="{{ $bidangStudi }}"
                                @selected(old('bagian', $jobPosting->bagian) === $bidangStudi)
                            >
                                {{ $bidangStudi }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Bagian Karyawan --}}
                <div
                    id="bagian-karyawan-wrapper"
                    class="{{ old('formasi', $jobPosting->formasi) === 'Karyawan' ? '' : 'hidden' }}"
                >

                    <label
                        for="bagian-karyawan-select"
                        class="block text-sm font-medium text-slate-700"
                    >
                        Bagian
                        <span class="text-[#F15A24]">*</span>
                    </label>

                    <select
                        id="bagian-karyawan-select"
                        class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
                    >

                        <option value="">
                            Pilih bagian
                        </option>

                        @foreach ($bagianKaryawanOptions as $bagian)

                            <option
                                value="{{ $bagian }}"
                                @selected(old('bagian', $jobPosting->bagian) === $bagian)
                            >
                                {{ $bagian }}
                            </option>

                        @endforeach

                    </select>

                </div>


                {{-- Nilai Bagian --}}
                <input
                    type="hidden"
                    id="bagian"
                    name="bagian"
                    value="{{ old('bagian', $jobPosting->bagian) }}"
                >

                @error('bagian')

                    <p class="-mt-4 text-sm text-red-600">
                        {{ $message }}
                    </p>

                @enderror


                {{-- Deskripsi --}}
                <div>

                    <label
                        for="deskripsi"
                        class="block text-sm font-medium text-slate-700"
                    >
                        Deskripsi Pekerjaan
                        <span class="text-[#F15A24]">*</span>
                    </label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="8"
                        required
                        class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm leading-6 text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
                    >{{ old('deskripsi', $jobPosting->deskripsi) }}</textarea>

                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        Deskripsi akan mengikuti formasi dan bidang atau bagian yang dipilih. Admin tetap dapat mengeditnya.
                    </p>

                    @error('deskripsi')

                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- Periode Lowongan --}}
                <div class="grid gap-6 sm:grid-cols-2">

                    <div>

                        <label
                            for="opened_at"
                            class="block text-sm font-medium text-slate-700"
                        >
                            Tanggal Mulai Dibuka
                            <span class="text-[#F15A24]">*</span>
                        </label>

                        <input
                            type="date"
                            id="opened_at"
                            name="opened_at"
                            value="{{ old('opened_at', optional($jobPosting->opened_at)->format('Y-m-d')) }}"
                            required
                            class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
                        >

                        @error('opened_at')

                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>


                    <div>

                        <label
                            for="closed_at"
                            class="block text-sm font-medium text-slate-700"
                        >
                            Tanggal Ditutup
                            <span class="text-[#F15A24]">*</span>
                        </label>

                        <input
                            type="date"
                            id="closed_at"
                            name="closed_at"
                            value="{{ old('closed_at', optional($jobPosting->closed_at)->format('Y-m-d')) }}"
                            required
                            class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
                        >

                        @error('closed_at')

                            <p class="mt-2 text-sm text-red-600">
                                {{ $message }}
                            </p>

                        @enderror

                    </div>

                </div>


                {{-- Status --}}
                <div>

                    <label
                        for="is_active"
                        class="block text-sm font-medium text-slate-700"
                    >
                        Status Lowongan
                        <span class="text-[#F15A24]">*</span>
                    </label>

                    <select
                        id="is_active"
                        name="is_active"
                        required
                        class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
                    >

                        <option
                            value="1"
                            @selected((string) old('is_active', $jobPosting->is_active ? '1' : '0') === '1')
                        >
                            Dibuka
                        </option>

                        <option
                            value="0"
                            @selected((string) old('is_active', $jobPosting->is_active ? '1' : '0') === '0')
                        >
                            Ditutup
                        </option>

                    </select>

                    @error('is_active')

                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- Action --}}
                <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">

                    <a
                        href="{{ route('lowongan.index') }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50"
                    >
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-[#17365D] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#0f2948]"
                    >
                        Simpan Perubahan
                    </button>

                </div>

            </form>

        </div>

    </div>


    {{-- Form Logic --}}
    <script>

        document.addEventListener('DOMContentLoaded', function () {

            const formasiSelect =
                document.getElementById('formasi');

            const bidangStudiWrapper =
                document.getElementById('bidang-studi-wrapper');

            const bidangStudiSelect =
                document.getElementById('bidang-studi-select');

            const bagianKaryawanWrapper =
                document.getElementById('bagian-karyawan-wrapper');

            const bagianKaryawanSelect =
                document.getElementById('bagian-karyawan-select');

            const bagianInput =
                document.getElementById('bagian');

            const deskripsiInput =
                document.getElementById('deskripsi');

            const deskripsiFormasi =
                @json($deskripsiFormasi);

            const deskripsiAwal =
                @json($jobPosting->deskripsi);


            function updateBagianValue() {

                const formasi =
                    formasiSelect.value;


                if (formasi === 'Guru Bidang Studi') {

                    bagianInput.value =
                        bidangStudiSelect.value;

                    return;
                }


                if (formasi === 'Karyawan') {

                    bagianInput.value =
                        bagianKaryawanSelect.value;

                    return;
                }


                bagianInput.value = '';

            }


            function getDeskripsiKey() {

                const formasi =
                    formasiSelect.value;


                if (formasi === 'Guru Bidang Studi') {

                    const bidangStudi =
                        bidangStudiSelect.value;

                    if (!bidangStudi) {
                        return null;
                    }

                    return (
                        'Guru Bidang Studi|' +
                        bidangStudi
                    );
                }


                if (formasi === 'Karyawan') {

                    const bagian =
                        bagianKaryawanSelect.value;

                    if (!bagian) {
                        return null;
                    }

                    return (
                        'Karyawan|' +
                        bagian
                    );
                }


                return formasi;

            }


            function updateDeskripsi(forceUpdate = false) {

                const key =
                    getDeskripsiKey();


                if (!key) {
                    return;
                }


                if (
                    deskripsiFormasi[key] &&
                    (
                        forceUpdate ||
                        deskripsiInput.value.trim() === '' ||
                        deskripsiInput.value.trim() === deskripsiAwal.trim()
                    )
                ) {

                    deskripsiInput.value =
                        deskripsiFormasi[key];

                }

            }


            function updateFormasiFields() {

                const formasi =
                    formasiSelect.value;


                if (formasi === 'Guru Bidang Studi') {

                    bidangStudiWrapper.classList.remove('hidden');

                    bagianKaryawanWrapper.classList.add('hidden');

                    bidangStudiSelect.required = true;

                    bagianKaryawanSelect.required = false;

                    bagianKaryawanSelect.value = '';

                    updateBagianValue();

                    return;
                }


                if (formasi === 'Karyawan') {

                    bidangStudiWrapper.classList.add('hidden');

                    bagianKaryawanWrapper.classList.remove('hidden');

                    bidangStudiSelect.required = false;

                    bagianKaryawanSelect.required = true;

                    bidangStudiSelect.value = '';

                    updateBagianValue();

                    return;
                }


                bidangStudiWrapper.classList.add('hidden');

                bagianKaryawanWrapper.classList.add('hidden');

                bidangStudiSelect.required = false;

                bagianKaryawanSelect.required = false;

                bidangStudiSelect.value = '';

                bagianKaryawanSelect.value = '';

                bagianInput.value = '';

            }


            formasiSelect.addEventListener(
                'change',
                function () {

                    updateFormasiFields();

                    updateBagianValue();

                    updateDeskripsi(true);

                }
            );


            bidangStudiSelect.addEventListener(
                'change',
                function () {

                    updateBagianValue();

                    updateDeskripsi(true);

                }
            );


            bagianKaryawanSelect.addEventListener(
                'change',
                function () {

                    updateBagianValue();

                    updateDeskripsi(true);

                }
            );


            updateFormasiFields();

            updateBagianValue();

        });

    </script>

@endsection