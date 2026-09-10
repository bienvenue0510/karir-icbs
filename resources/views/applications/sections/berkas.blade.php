{{-- Section: Berkas Lamaran --}}

<section class="mt-12">
    <div class="mb-6 border-b border-slate-200 pb-4">
        <h2 class="text-xl font-semibold text-[#17365D]">
            Upload Berkas Lamaran
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Silakan unggah foto diri terbaru dan dokumen lamaran sesuai ketentuan.
        </p>
    </div>

    <div class="space-y-6">

        {{-- Foto Diri --}}
        <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6">

            <label
                for="foto_diri"
                class="block text-sm font-medium text-slate-700"
            >
                Foto Diri Terbaru
                <span class="text-[#F15A24]">*</span>
            </label>

            <p class="mt-1 text-xs leading-5 text-slate-500">
                Unggah foto diri terbaru.
            </p>

            <input
                type="file"
                id="foto_diri"
                name="foto_diri"
                accept="image/jpeg,image/png,image/jpg"
                required
                class="mt-3 block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#17365D] file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-[#122c4c]"
            >

            <p class="mt-3 text-xs leading-5 text-slate-500">
                Format: JPG, JPEG, atau PNG. Maksimal ukuran file: 10MB
            </p>

        </div>


        {{-- Dokumen Wajib --}}
        <div class="rounded-xl border border-dashed border-slate-300 bg-slate-50 p-6">

            <label
                for="berkas_lamaran"
                class="block text-sm font-medium text-slate-700"
            >
                Berkas Lamaran
                <span class="text-[#F15A24]">*</span>
            </label>

            <p class="mt-1 text-xs leading-5 text-slate-500">
                Gabungkan dokumen-dokumen berikut menjadi satu file PDF sebelum diunggah.
            </p>

            <input
                type="file"
                id="berkas_lamaran"
                name="berkas_lamaran"
                accept=".pdf,application/pdf"
                required
                class="mt-3 block w-full text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-[#17365D] file:px-4 file:py-2 file:text-sm file:font-medium file:text-white hover:file:bg-[#122c4c]"
            >

            <p class="mt-3 text-xs leading-5 text-slate-500">
                Format: PDF. Maksimal ukuran file: 10 MB.
            </p>

            <div class="mt-4 rounded-lg bg-white p-4 text-sm leading-6 text-slate-600 ring-1 ring-slate-200">

                <p class="font-medium text-slate-700">
                    Dokumen yang WAJIB digabungkan:
                </p>

                <ul class="mt-2 list-disc space-y-1 pl-5">
                    <li>Surat lamaran tulis tangan yang ditujukan kepada Bagian SDM ICBS Payakumbuh</li>
                    <li>Curriculum Vitae (CV) terbaru</li>
                    <li>Fotokopi ijazah & transkrip nilai pendidikan terakhir (dilegalisir)</li>
                    <li>Surat keterangan lulus dan nilai akademik dari universitas bila belum memiliki ijazah resmi</li>
                    <li>Fotokopi KTP & KK</li>
                    <li>Fotokopi piagam penghargaan/sertifikat keahlian/sertifikat pelatihan/seminar (bila ada)</li>
                    <li>Surat pengalaman kerja (bila ada)</li>
                </ul>

            </div>

        </div>

    </div>
</section>