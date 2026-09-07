{{-- Section: Bahasa Asing & Media Sosial --}}

<section class="mt-12">
    <div class="mb-6 border-b border-slate-200 pb-4">
        <h2 class="text-xl font-semibold text-[#17365D]">
            Bahasa Asing & Media Sosial
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Informasi tambahan mengenai kemampuan bahasa dan akun media sosial.
        </p>
    </div>

    {{-- Bahasa Asing --}}
    <div>
        <p class="text-sm font-medium text-slate-700">
            Bahasa Asing Yang Dikuasai
        </p>

        <div class="mt-3 grid gap-3 sm:grid-cols-2 md:grid-cols-3">

            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 transition hover:bg-slate-50">
                <input
                    type="checkbox"
                    name="bahasa_asing[]"
                    value="Arab"
                    class="h-4 w-4 rounded border-slate-300 text-[#17365D] focus:ring-[#17365D]"
                >
                <span class="text-sm text-slate-700">Arab</span>
            </label>

            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 transition hover:bg-slate-50">
                <input
                    type="checkbox"
                    name="bahasa_asing[]"
                    value="Inggris"
                    class="h-4 w-4 rounded border-slate-300 text-[#17365D] focus:ring-[#17365D]"
                >
                <span class="text-sm text-slate-700">Inggris</span>
            </label>

            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 transition hover:bg-slate-50">
                <input
                    type="checkbox"
                    name="bahasa_asing[]"
                    value="Mandarin"
                    class="h-4 w-4 rounded border-slate-300 text-[#17365D] focus:ring-[#17365D]"
                >
                <span class="text-sm text-slate-700">Mandarin</span>
            </label>

            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 transition hover:bg-slate-50">
                <input
                    type="checkbox"
                    name="bahasa_asing[]"
                    value="Jepang"
                    class="h-4 w-4 rounded border-slate-300 text-[#17365D] focus:ring-[#17365D]"
                >
                <span class="text-sm text-slate-700">Jepang</span>
            </label>

            <label class="flex cursor-pointer items-center gap-3 rounded-xl border border-slate-200 p-3 transition hover:bg-slate-50">
                <input
                    type="checkbox"
                    name="bahasa_asing[]"
                    value="Other"
                    class="h-4 w-4 rounded border-slate-300 text-[#17365D] focus:ring-[#17365D]"
                >
                <span class="text-sm text-slate-700">Lainnya</span>
            </label>

        </div>
    </div>

    {{-- Media Sosial --}}
    <div class="mt-8 grid gap-6 md:grid-cols-3">

        {{-- Facebook --}}
        <div>
            <label for="facebook" class="block text-sm font-medium text-slate-700">
                Nama Akun Facebook
                <span class="text-[#F15A24]">*</span>
            </label>

            <input
                type="text"
                id="facebook"
                name="facebook"
                required
                placeholder="Tidak Punya/Tidak Aktif"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
        </div>

        {{-- Instagram --}}
        <div>
            <label for="instagram" class="block text-sm font-medium text-slate-700">
                Nama Akun Instagram
                <span class="text-[#F15A24]">*</span>
            </label>

            <input
                type="text"
                id="instagram"
                name="instagram"
                required
                placeholder="Tidak Punya/Tidak Aktif"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
        </div>

        {{-- TikTok --}}
        <div>
            <label for="tiktok" class="block text-sm font-medium text-slate-700">
                Nama Akun Tiktok
                <span class="text-[#F15A24]">*</span>
            </label>

            <input
                type="text"
                id="tiktok"
                name="tiktok"
                required
                placeholder="Tidak Punya/Tidak Aktif"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
        </div>

    </div>
</section>