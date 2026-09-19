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
                @selected(old('formasi', $selectedFormasi ?? '') === 'Guru Bidang Studi')
            >
                Guru Bidang Studi
            </option>

            <option
                value="Pembina Asrama (Musyrif)"
                @selected(old('formasi', $selectedFormasi ?? '') === 'Pembina Asrama (Musyrif)')
            >
                Pembina Asrama (Musyrif)
            </option>

            <option
                value="Tenaga Kesehatan"
                @selected(old('formasi', $selectedFormasi ?? '') === 'Tenaga Kesehatan')
            >
                Tenaga Kesehatan
            </option>

            <option
                value="Karyawan"
                @selected(old('formasi', $selectedFormasi ?? '') === 'Karyawan')
            >
                Karyawan
            </option>
        </select>
    </div>


    {{-- Bidang Studi --}}
    <div
        id="bidang-studi-wrapper"
        class="mt-6 {{ old('formasi', $selectedFormasi ?? '') === 'Guru Bidang Studi' ? '' : 'hidden' }}"
    >
        <label
            for="bidang_studi"
            class="block text-sm font-medium text-slate-700"
        >
            Mata Pelajaran/Bidang Studi yang dilamar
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

            <option
                value="Aqidah"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Aqidah')
            >
                Aqidah
            </option>

            <option
                value="Bahasa Arab"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Bahasa Arab')
            >
                Bahasa Arab
            </option>

            <option
                value="Bahasa Jepang"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Bahasa Jepang')
            >
                Bahasa Jepang
            </option>

            <option
                value="Bahasa Indonesia"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Bahasa Indonesia')
            >
                Bahasa Indonesia
            </option>

            <option
                value="Bahasa Inggris"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Bahasa Inggris')
            >
                Bahasa Inggris
            </option>

            <option
                value="Budaya Alam Minangkabau"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Budaya Alam Minangkabau')
            >
                Budaya Alam Minangkabau
            </option>

            <option
                value="Bimbingan Konseling"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Bimbingan Konseling')
            >
                Bimbingan Konseling
            </option>

            <option
                value="Biologi"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Biologi')
            >
                Biologi
            </option>

            <option
                value="Ekonomi"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Ekonomi')
            >
                Ekonomi
            </option>

            <option
                value="Fiqh"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Fiqh')
            >
                Fiqh
            </option>

            <option
                value="Fisika"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Fisika')
            >
                Fisika
            </option>

            <option
                value="Geografi"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Geografi')
            >
                Geografi
            </option>

            <option
                value="Hadist"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Hadist')
            >
                Hadist
            </option>

            <option
                value="Informatika"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Informatika')
            >
                Informatika
            </option>

            <option
                value="IPA"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'IPA')
            >
                IPA
            </option>

            <option
                value="IPS"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'IPS')
            >
                IPS
            </option>

            <option
                value="Kimia"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Kimia')
            >
                Kimia
            </option>

            <option
                value="Matematika"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Matematika')
            >
                Matematika
            </option>

            <option
                value="Muhadatsah"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Muhadatsah')
            >
                Muhadatsah
            </option>

            <option
                value="Nahwu"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Nahwu')
            >
                Nahwu
            </option>

            <option
                value="PAI"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'PAI')
            >
                PAI
            </option>

            <option
                value="Pendidikan Kewarganegaraan"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Pendidikan Kewarganegaraan')
            >
                Pendidikan Kewarganegaraan
            </option>

            <option
                value="Penjaskes"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Penjaskes')
            >
                Penjaskes
            </option>

            <option
                value="Sejarah"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Sejarah')
            >
                Sejarah
            </option>

            <option
                value="Seni Budaya"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Seni Budaya')
            >
                Seni Budaya
            </option>

            <option
                value="Shorof"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Shorof')
            >
                Shorof
            </option>

            <option
                value="Sosiologi"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Sosiologi')
            >
                Sosiologi
            </option>

            <option
                value="Tafsir"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Tafsir')
            >
                Tafsir
            </option>

            <option
                value="Tahfidz"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Tahfidz')
            >
                Tahfidz
            </option>

            <option
                value="Tarikh"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Tarikh')
            >
                Tarikh
            </option>

            <option
                value="Ulum Hadist"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Ulum Hadist')
            >
                Ulum Hadist
            </option>

            <option
                value="Ulum Tafsir"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Ulum Tafsir')
            >
                Ulum Tafsir
            </option>

            <option
                value="Ushul Fiqih"
                @selected(old('bidang_studi', $selectedBidangStudi ?? '') === 'Ushul Fiqih')
            >
                Ushul Fiqih
            </option>
        </select>
    </div>
</section>