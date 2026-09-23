{{-- Section: Data Lamaran --}}

<section>

    <div class="mb-6 border-b border-slate-200 pb-4">

        <h2 class="text-xl font-semibold text-[#17365D]">
            Data Lamaran
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Informasi dasar mengenai posisi yang Anda lamar.
        </p>

    </div>

    {{-- Job Posting --}}

    @if(!empty($jobPostingId))

        <input
            type="hidden"
            name="job_posting_id"
            value="{{ $jobPostingId }}"
        >

    @endif

    {{-- Formasi --}}

    <div>

        <label
            for="formasi"
            class="block text-sm font-medium text-slate-700"
        >
            Formasi yang ingin Anda lamar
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

            <option
                value="Guru Bidang Studi"
                @selected(
                    old(
                        'formasi',
                        $selectedFormasi ?? ''
                    ) === 'Guru Bidang Studi'
                )
            >
                Guru Bidang Studi
            </option>

            <option
                value="Pembina Asrama (Musyrif)"
                @selected(
                    old(
                        'formasi',
                        $selectedFormasi ?? ''
                    ) === 'Pembina Asrama (Musyrif)'
                )
            >
                Pembina Asrama (Musyrif)
            </option>

            <option
                value="Tenaga Kesehatan"
                @selected(
                    old(
                        'formasi',
                        $selectedFormasi ?? ''
                    ) === 'Tenaga Kesehatan'
                )
            >
                Tenaga Kesehatan
            </option>

            <option
                value="Karyawan"
                @selected(
                    old(
                        'formasi',
                        $selectedFormasi ?? ''
                    ) === 'Karyawan'
                )
            >
                Karyawan
            </option>

            <option
                value="Sekuriti"
                @selected(
                    old(
                        'formasi',
                        $selectedFormasi ?? ''
                    ) === 'Sekuriti'
                )
            >
                Sekuriti
            </option>

        </select>

    </div>

    {{-- Bidang Studi --}}

    <div
        id="bidang-studi-wrapper"
        class="mt-6 {{
            old(
                'formasi',
                $selectedFormasi ?? ''
            ) === 'Guru Bidang Studi'
                ? ''
                : 'hidden'
        }}"
    >

        <label
            for="bidang_studi"
            class="block text-sm font-medium text-slate-700"
        >
            Bidang Studi yang Dilamar
            <span class="text-[#F15A24]">*</span>
        </label>

        <p class="mt-1 text-sm text-slate-500">
            Diisi khusus bagi pelamar Guru Bidang Studi.
        </p>

        <select
            id="bidang_studi"
            name="bidang_studi"
            class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
        >

            <option value="">
                Pilih bidang studi
            </option>

            @foreach([
                'Aqidah',
                'Bahasa Arab',
                'Bahasa Jepang',
                'Bahasa Indonesia',
                'Bahasa Inggris',
                'Budaya Alam Minangkabau',
                'Bimbingan Konseling',
                'Biologi',
                'Ekonomi',
                'Fiqh',
                'Fisika',
                'Geografi',
                'Hadist',
                'Informatika',
                'IPA',
                'IPS',
                'Kimia',
                'Matematika',
                'Muhadatsah',
                'Nahwu',
                'PAI',
                'Pendidikan Kewarganegaraan',
                'Penjaskes',
                'Sejarah',
                'Seni Budaya',
                'Shorof',
                'Sosiologi',
                'Tafsir',
                'Tahfidz',
                'Tarikh',
                'Ulum Hadist',
                'Ulum Tafsir',
                'Ushul Fiqih',
            ] as $bidangStudi)

                <option
                    value="{{ $bidangStudi }}"
                    @selected(
                        old(
                            'bidang_studi',
                            $selectedBidangStudi ?? ''
                        ) === $bidangStudi
                    )
                >
                    {{ $bidangStudi }}
                </option>

            @endforeach

        </select>

    </div>

    {{-- Bagian --}}

    <div
        id="bagian-wrapper"
        class="mt-6 {{
            old(
                'formasi',
                $selectedFormasi ?? ''
            ) === 'Karyawan'
                ? ''
                : 'hidden'
        }}"
    >

        <label
            for="bagian"
            class="block text-sm font-medium text-slate-700"
        >
            Bagian
            <span class="text-[#F15A24]">*</span>
        </label>

        <p class="mt-1 text-sm text-slate-500">
            Diisi khusus bagi pelamar Karyawan.
        </p>

        <select
            id="bagian"
            name="bagian"
            class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
        >

            <option value="">
                Pilih bagian
            </option>

            @foreach([
                'Keuangan',
                'Bendahara BOS',
                'Tata Usaha Sekolah',
                'Pustakawan',
                'Staf Administrasi',
            ] as $bagian)

                <option
                    value="{{ $bagian }}"
                    @selected(
                        old(
                            'bagian',
                            $selectedBagian ?? ''
                        ) === $bagian
                    )
                >
                    {{ $bagian }}
                </option>

            @endforeach

        </select>

    </div>

</section>