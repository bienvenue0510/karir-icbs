{{-- Section: Komitmen Pelamar --}}

<section class="mt-12">
    <div class="mb-6 border-b border-slate-200 pb-4">
        <h2 class="text-xl font-semibold text-[#17365D]">
            Komitmen Pelamar
            <span class="text-[#F15A24]">*</span>
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Kesediaan dan komitmen selama bekerja di ICBS Payakumbuh.
        </p>
    </div>

    <div class="space-y-4">

        {{-- Komitmen Masa Tugas --}}
        <label class="flex cursor-pointer gap-3 rounded-xl border border-slate-200 p-4 transition hover:bg-slate-50">
            <input
                type="checkbox"
                name="komitmen_masa_tugas"
                value="Bersedia melaksanakan tugas sekurang-kurangnya 1 tahun/selama masa kontrak berlaku"
                class="mt-1 h-4 w-4 rounded border-slate-300 text-[#17365D] focus:ring-[#17365D]"
            >

            <span class="text-sm leading-6 text-slate-700">
                Bersedia melaksanakan tugas sekurang-kurangnya 1 tahun/selama masa kontrak berlaku.
            </span>
        </label>

        {{-- Komitmen Tidak Mengikuti Seleksi Lain --}}
        <label class="flex cursor-pointer gap-3 rounded-xl border border-slate-200 p-4 transition hover:bg-slate-50">
            <input
                type="checkbox"
                name="komitmen_tidak_mengikuti_seleksi_lain"
                value="Bersedia tidak mengikuti seleksi di instansi lain selama masa kontrak masih berlaku"
                class="mt-1 h-4 w-4 rounded border-slate-300 text-[#17365D] focus:ring-[#17365D]"
            >

            <span class="text-sm leading-6 text-slate-700">
                Bersedia tidak mengikuti seleksi di instansi lain selama masa kontrak masih berlaku.
            </span>
        </label>

    </div>
</section>