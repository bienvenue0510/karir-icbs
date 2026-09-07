{{-- Section: Kualifikasi --}}

<section class="mt-12">
    <div class="mb-6 border-b border-slate-200 pb-4">
        <h2 class="text-xl font-semibold text-[#17365D]">
            Kualifikasi
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Informasi pendidikan dan kondisi terkait proses rekrutmen.
        </p>
    </div>

    <div class="space-y-6">

        {{-- Pendidikan --}}
        <div>
            <label for="pendidikan_terakhir" class="block text-sm font-medium text-slate-700">
                Jenjang Pendidikan Terakhir
                <span class="text-[#F15A24]">*</span>
            </label>

            <select
                id="pendidikan_terakhir"
                name="pendidikan_terakhir"
                required
                class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
                <option value="">Pilih jenjang pendidikan</option>
                <option value="Doktoral (S3)">Doktoral (S3)</option>
                <option value="Magister (S2)">Magister (S2)</option>
                <option value="Sarjana (S1)">Sarjana (S1)</option>
                <option value="Profesi">Profesi</option>
                <option value="Diploma">Diploma</option>
                <option value="SMA/Pondok Pesantren/Sederajat">
                    SMA/Pondok Pesantren/Sederajat
                </option>
            </select>
        </div>

        {{-- Aktivitas Pendidikan --}}
        <div>
            <label for="aktivitas_pendidikan" class="block text-sm font-medium text-slate-700">
                Aktivitas pendidikan
                <span class="text-[#F15A24]">*</span>
            </label>

            <select
                id="aktivitas_pendidikan"
                name="aktivitas_pendidikan"
                required
                class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
                <option value="">Pilih aktivitas pendidikan</option>
                <option value="Sedang menempuh studi S1/S2/S3/Profesi">
                    Sedang menempuh studi S1/S2/S3/Profesi
                </option>
                <option value="Sudah menyelesaikan studi">
                    Sudah menyelesaikan studi
                </option>
                <option value="Other">
                    Lainnya
                </option>
            </select>
        </div>

        {{-- Rekrutmen Instansi Lain --}}
        <div>
            <label for="rekrutmen_instansi_lain" class="block text-sm font-medium text-slate-700">
                Rekrutmen di instansi lain
                <span class="text-[#F15A24]">*</span>
            </label>

            <select
                id="rekrutmen_instansi_lain"
                name="rekrutmen_instansi_lain"
                required
                class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
                <option value="">Pilih jawaban</option>
                <option value="Sedang mengikuti proses seleksi di instansi lain">
                    Sedang mengikuti proses seleksi di instansi lain
                </option>
                <option value="Hanya mengajukan lamaran ke ICBS Payakumbuh">
                    Hanya mengajukan lamaran ke ICBS Payakumbuh
                </option>
            </select>
        </div>

        {{-- Merokok --}}
        <div>
            <label for="merokok" class="block text-sm font-medium text-slate-700">
                Apakah saudara merokok?
                <span class="text-[#F15A24]">*</span>
            </label>

            <select
                id="merokok"
                name="merokok"
                required
                class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
                <option value="">Pilih jawaban</option>
                <option value="0">Tidak</option>
                <option value="1">Ya</option>
            </select>
        </div>

    </div>
</section>