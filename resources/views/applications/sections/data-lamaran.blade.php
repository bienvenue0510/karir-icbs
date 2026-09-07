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
        <label for="formasi" class="block text-sm font-medium text-slate-700">
            Formasi yang ingin Anda lamar
            <span class="text-[#F15A24]">*</span>
        </label>

        <select
            id="formasi"
            name="formasi"
            required
            class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
        >
            <option value="">Pilih formasi</option>
            <option value="Guru Bidang Studi">Guru Bidang Studi</option>
            <option value="Pembina Asrama (Musyrif)">Pembina Asrama (Musyrif)</option>
            <option value="Tenaga Kesehatan">Tenaga Kesehatan</option>
            <option value="Karyawan">Karyawan</option>
        </select>
    </div>

    {{-- Bidang Studi --}}
    <div id="bidang-studi-wrapper" class="mt-6 hidden">
        <label for="bidang_studi" class="block text-sm font-medium text-slate-700">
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
            <option value="">Pilih bidang studi</option>
            <option value="Aqidah">Aqidah</option>
            <option value="Bahasa Arab">Bahasa Arab</option>
            <option value="Bahasa Jepang">Bahasa Jepang</option>
            <option value="Bahasa Indonesia">Bahasa Indonesia</option>
            <option value="Bahasa Inggris">Bahasa Inggris</option>
            <option value="Budaya Alam Minangkabau">Budaya Alam Minangkabau</option>
            <option value="Bimbingan Konseling">Bimbingan Konseling</option>
            <option value="Biologi">Biologi</option>
            <option value="Ekonomi">Ekonomi</option>
            <option value="Fiqh">Fiqh</option>
            <option value="Fisika">Fisika</option>
            <option value="Geografi">Geografi</option>
            <option value="Hadist">Hadist</option>
            <option value="Informatika">Informatika</option>
            <option value="IPA">IPA</option>
            <option value="IPS">IPS</option>
            <option value="Kimia">Kimia</option>
            <option value="Matematika">Matematika</option>
            <option value="Muhadatsah">Muhadatsah</option>
            <option value="Nahwu">Nahwu</option>
            <option value="PAI">PAI</option>
            <option value="Pendidikan Kewarganegaraan">Pendidikan Kewarganegaraan</option>
            <option value="Penjaskes">Penjaskes</option>
            <option value="Sejarah">Sejarah</option>
            <option value="Seni Budaya">Seni Budaya</option>
            <option value="Shorof">Shorof</option>
            <option value="Sosiologi">Sosiologi</option>
            <option value="Tafsir">Tafsir</option>
            <option value="Tahfidz">Tahfidz</option>
            <option value="Tarikh">Tarikh</option>
            <option value="Ulum Hadist">Ulum Hadist</option>
            <option value="Ulum Tafsir">Ulum Tafsir</option>
            <option value="Ushul Fiqih">Ushul Fiqih</option>
        </select>
    </div>
</section>