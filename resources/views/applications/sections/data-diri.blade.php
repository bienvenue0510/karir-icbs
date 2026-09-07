{{-- Section: Data Diri --}}

<section class="mt-12">
    <div class="mb-6 border-b border-slate-200 pb-4">
        <h2 class="text-xl font-semibold text-[#17365D]">
            Data Diri
        </h2>

        <p class="mt-1 text-sm text-slate-500">
            Lengkapi identitas dan informasi kontak Anda.
        </p>
    </div>

    <div class="grid gap-6 md:grid-cols-2">

        {{-- Nama --}}
        <div>
            <label for="name" class="block text-sm font-medium text-slate-700">
                Nama Lengkap
                <span class="text-[#F15A24]">*</span>
            </label>

            <input
                type="text"
                id="name"
                name="name"
                required
                placeholder="Masukkan nama lengkap"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-slate-700">
                Email
                <span class="text-[#F15A24]">*</span>
            </label>

            <input
                type="email"
                id="email"
                name="email"
                required
                placeholder="nama@email.com"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
        </div>

        {{-- Phone --}}
        <div>
            <label for="phone" class="block text-sm font-medium text-slate-700">
                Nomor WhatsApp/Telepon
                <span class="text-[#F15A24]">*</span>
            </label>

            <input
                type="tel"
                id="phone"
                name="phone"
                required
                placeholder="08xxxxxxxxxx"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
        </div>

        {{-- Jenis Kelamin --}}
        <div>
            <label for="jenis_kelamin" class="block text-sm font-medium text-slate-700">
                Jenis Kelamin
                <span class="text-[#F15A24]">*</span>
            </label>

            <select
                id="jenis_kelamin"
                name="jenis_kelamin"
                required
                class="mt-2 block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
                <option value="Laki-Laki">Laki-Laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>

    </div>
</section>