@extends('admin.layouts.app')

@section('title', 'Edit Lowongan — Admin Karir ICBS')

@section('heading', 'Edit Lowongan')

@section('content')

    <div class="mx-auto max-w-4xl">

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

            <div class="mb-8 border-b border-slate-200 pb-6">

                <h2 class="text-xl font-bold text-[#17365D]">
                    Edit Lowongan
                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-500">
                    Perbarui informasi lowongan yang dipilih.
                </p>

            </div>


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
                        for="bidang_studi"
                        class="block text-sm font-medium text-slate-700"
                    >
                        Bidang Studi
                        <span class="text-[#F15A24]">*</span>
                    </label>

                    <select
                        id="bidang_studi"
                        name="bidang_studi"
                        class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
                    >

                        <option value="">
                            Pilih bidang studi
                        </option>

                        @foreach ($bidangStudiOptions as $bidangStudi)

                            <option
                                value="{{ $bidangStudi }}"
                                @selected(old('bidang_studi', $jobPosting->bidang_studi) === $bidangStudi)
                            >
                                {{ $bidangStudi }}
                            </option>

                        @endforeach

                    </select>

                    @error('bidang_studi')

                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                {{-- Deskripsi --}}
                <div>

                    <label
                        for="deskripsi"
                        class="block text-sm font-medium text-slate-700"
                    >
                        Deskripsi Lowongan
                        <span class="text-[#F15A24]">*</span>
                    </label>

                    <textarea
                        id="deskripsi"
                        name="deskripsi"
                        rows="6"
                        required
                        class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm leading-6 text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
                    >{{ old('deskripsi', $jobPosting->deskripsi) }}</textarea>

                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        Deskripsi dapat disesuaikan sebelum disimpan.
                    </p>

                    @error('deskripsi')

                        <p class="mt-2 text-sm text-red-600">
                            {{ $message }}
                        </p>

                    @enderror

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


    <script>
        const formasiSelect = document.getElementById('formasi');
        const bidangStudiWrapper = document.getElementById('bidang-studi-wrapper');
        const bidangStudiSelect = document.getElementById('bidang_studi');
        const deskripsiInput = document.getElementById('deskripsi');

        const deskripsiFormasi = @json($deskripsiFormasi);

        const deskripsiAwal = @json($jobPosting->deskripsi);

        function updateFormasiFields() {

            const formasi = formasiSelect.value;

            if (formasi === 'Guru Bidang Studi') {

                bidangStudiWrapper.classList.remove('hidden');
                bidangStudiSelect.required = true;

            } else {

                bidangStudiWrapper.classList.add('hidden');
                bidangStudiSelect.required = false;
                bidangStudiSelect.value = '';

            }

        }

        formasiSelect.addEventListener(
            'change',
            function () {

                updateFormasiFields();

                const formasi = this.value;

                if (deskripsiFormasi[formasi]) {
                    deskripsiInput.value = deskripsiFormasi[formasi];
                } else {
                    deskripsiInput.value = '';
                }

            }
        );

        updateFormasiFields();
    </script>

@endsection