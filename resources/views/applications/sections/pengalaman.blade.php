{{-- Section: Latar Belakang & Pengalaman --}}

<section class="mt-12">
    <div class="mb-6 border-b border-slate-200 pb-4">
        <h2 class="text-xl font-semibold text-[#17365D]">
            Latar Belakang & Pengalaman
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Ceritakan pengalaman dan pencapaian yang pernah Anda miliki.
        </p>
    </div>

    <div class="space-y-6">

        {{-- Kursus Pelatihan --}}
        <div>
            <label for="kursus_pelatihan" class="block text-sm font-medium text-slate-700">
                Kursus Pelatihan Yang Pernah Diikuti
            </label>

            <textarea
                id="kursus_pelatihan"
                name="kursus_pelatihan"
                rows="4"
                placeholder="Nama Pelatihan - Lokasi Pelatihan - Lembaga Pelaksana - Tahun Pelatihan"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            ></textarea>

            <p class="mt-2 text-xs text-slate-500">
                Format: Nama Pelatihan (spasi) Lokasi Pelatihan (spasi) Lembaga Pelaksana (spasi) Tahun Pelatihan
            </p>
        </div>

        {{-- Pengalaman Kerja --}}
        <div>
            <label for="pengalaman_kerja" class="block text-sm font-medium text-slate-700">
                Pengalaman Kerja
            </label>

            <textarea
                id="pengalaman_kerja"
                name="pengalaman_kerja"
                rows="4"
                placeholder="Jabatan - Instansi/Perusahaan - Tahun"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            ></textarea>

            <p class="mt-2 text-xs text-slate-500">
                Format: Jabatan (spasi) Instansi/Perusahaan (spasi) Tahun
            </p>
        </div>

        {{-- Pengalaman Organisasi --}}
        <div>
            <label for="pengalaman_organisasi" class="block text-sm font-medium text-slate-700">
                Pengalaman Organisasi
            </label>

            <textarea
                id="pengalaman_organisasi"
                name="pengalaman_organisasi"
                rows="4"
                placeholder="Jabatan - Nama Organisasi - Tahun"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            ></textarea>

            <p class="mt-2 text-xs text-slate-500">
                Format: Jabatan (spasi) Nama Organisasi (spasi) Tahun
            </p>
        </div>

        {{-- Prestasi --}}
        <div>
            <label for="prestasi" class="block text-sm font-medium text-slate-700">
                Prestasi Yang Pernah Diraih
            </label>

            <textarea
                id="prestasi"
                name="prestasi"
                rows="4"
                placeholder="Peringkat/Peran - Nama Kompetensi/Event - Penyelenggara - Tahun"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            ></textarea>

            <p class="mt-2 text-xs text-slate-500">
                Format: Peringkat/Peran (spasi) Nama Kompetensi/Event Yang Diikuti (spasi) Penyelenggara Kegiatan (spasi) Tahun Pelaksanaan
            </p>
        </div>

        {{-- Alasan Bergabung --}}
        <div>
            <label for="alasan_bergabung" class="block text-sm font-medium text-slate-700">
                Alasan ingin bergabung di ICBS Payakumbuh
                <span class="text-[#F15A24]">*</span>
            </label>

            <textarea
                id="alasan_bergabung"
                name="alasan_bergabung"
                rows="5"
                required
                placeholder="Tuliskan alasan Anda ingin bergabung dengan ICBS Payakumbuh..."
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            ></textarea>
        </div>

    </div>
</section>