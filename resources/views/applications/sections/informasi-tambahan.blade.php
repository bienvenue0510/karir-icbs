{{-- Section: Informasi Tambahan --}}

<section class="mt-12">
    <div class="mb-6 border-b border-slate-200 pb-4">
        <h2 class="text-xl font-semibold text-[#17365D]">
            Informasi Tambahan
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Informasi tambahan yang diperlukan dalam proses rekrutmen.
        </p>
    </div>

    <div class="space-y-6">

        {{-- Riwayat Penyakit --}}
        <div>
            <label
                for="riwayat_penyakit"
                class="block text-sm font-medium text-slate-700"
            >
                Apakah anda memiliki riwayat penyakit?
                <span class="text-[#F15A24]">*</span>
            </label>

            <textarea
                id="riwayat_penyakit"
                name="riwayat_penyakit"
                rows="3"
                required
                placeholder="Jika ada, sebutkan nama penyakit. Jika tidak ada, tuliskan 'Tidak Ada'."
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            ></textarea>
        </div>


        {{-- Riwayat Kecelakaan --}}
        <div>
            <label
                for="riwayat_kecelakaan"
                class="block text-sm font-medium text-slate-700"
            >
                Pernahkah Anda mengalami kecelakaan berat?
                <span class="text-[#F15A24]">*</span>
            </label>

            <textarea
                id="riwayat_kecelakaan"
                name="riwayat_kecelakaan"
                rows="3"
                required
                placeholder="Jika pernah, sebutkan jenis dan waktu kejadian. Jika tidak, tuliskan 'Tidak Pernah'."
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            ></textarea>
        </div>


        {{-- Kepemilikan Kendaraan --}}
        <div>
            <label
                for="kepemilikan_kendaraan"
                class="block text-sm font-medium text-slate-700"
            >
                Kepemilikan kendaraan bermotor
            </label>

            <select
                id="kepemilikan_kendaraan"
                name="kepemilikan_kendaraan"
                class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
                <option value="">Pilih jawaban</option>
                <option value="Sepeda motor">
                    Sepeda motor
                </option>
                <option value="Mobil">
                    Mobil
                </option>
                <option value="Sepeda motor dan mobil">
                    Sepeda motor dan mobil
                </option>
                <option value="Tidak memiliki kendaraan">
                    Tidak memiliki kendaraan
                </option>
            </select>
        </div>


        {{-- Kesediaan Pembina Asrama --}}
        <div>
            <label
                for="kesediaan_pembina_asrama"
                class="block text-sm font-medium text-slate-700"
            >
                Kesediaan menjadi Pembina Asrama
                <span class="text-[#F15A24]">*</span>
            </label>

            <select
                id="kesediaan_pembina_asrama"
                name="kesediaan_pembina_asrama"
                required
                class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-700 shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
                <option value="">Pilih jawaban</option>

                <option value="Bersedia">
                    Bersedia
                </option>

                <option value="Belum bersedia">
                    Belum bersedia
                </option>

                <option value="Akan mempertimbangkan">
                    Akan mempertimbangkan
                </option>

                <option value="Telah mendaftar sebagai Pembina Asrama">
                    Telah mendaftar sebagai Pembina Asrama
                </option>

                <option value="Tidak mendaftar untuk bertugas di asrama">
                    Tidak mendaftar untuk bertugas di asrama
                </option>
            </select>
        </div>

    </div>
</section>