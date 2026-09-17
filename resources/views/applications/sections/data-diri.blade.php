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

        {{-- Tempat Lahir --}}
        <div>
            <label for="tempat_lahir" class="block text-sm font-medium text-slate-700">
                Tempat Lahir
                <span class="text-[#F15A24]">*</span>
            </label>

            <input
                type="text"
                id="tempat_lahir"
                name="tempat_lahir"
                required
                placeholder="Masukkan tempat lahir"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
        </div>

        {{-- Tanggal Lahir --}}
        <div>
            <label for="tanggal_lahir" class="block text-sm font-medium text-slate-700">
                Tanggal Lahir
                <span class="text-[#F15A24]">*</span>
            </label>

            <input
                type="date"
                id="tanggal_lahir"
                name="tanggal_lahir"
                required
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
                <option value="">Pilih jenis kelamin</option>
                <option value="Laki-Laki">Laki-Laki</option>
                <option value="Perempuan">Perempuan</option>
            </select>
        </div>

        {{-- Status Perkawinan --}}
        <div class="md:col-span-2">
            <label class="block text-sm font-medium text-slate-700">
                Status Perkawinan
                <span class="text-[#F15A24]">*</span>
            </label>

            <div class="mt-3 flex flex-wrap gap-6">

                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input
                        type="radio"
                        name="status_perkawinan"
                        value="Menikah"
                        required
                        class="h-4 w-4 border-slate-300 text-[#17365D] focus:ring-[#17365D]"
                    >
                    Menikah
                </label>

                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input
                        type="radio"
                        name="status_perkawinan"
                        value="Belum Menikah"
                        class="h-4 w-4 border-slate-300 text-[#17365D] focus:ring-[#17365D]"
                    >
                    Belum Menikah
                </label>

                <label class="flex items-center gap-2 text-sm text-slate-700">
                    <input
                        type="radio"
                        name="status_perkawinan"
                        value="Duda/Janda"
                        class="h-4 w-4 border-slate-300 text-[#17365D] focus:ring-[#17365D]"
                    >
                    Duda/Janda
                </label>

            </div>
        </div>

        {{-- Alamat sesuai KTP --}}
        <div class="md:col-span-2">
            <label for="alamat_ktp" class="block text-sm font-medium text-slate-700">
                Alamat Sesuai KTP
                <span class="text-[#F15A24]">*</span>
            </label>

            <textarea
                id="alamat_ktp"
                name="alamat_ktp"
                rows="3"
                required
                placeholder="Masukkan alamat lengkap sesuai KTP"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            ></textarea>
        </div>

        {{-- Kota/Kabupaten Asal Pelamar --}}
        <div class="md:col-span-2">
            <label for="kota_kabupaten_asal" class="block text-sm font-medium text-slate-700">
                Kota/Kabupaten Asal Pelamar
                <span class="text-[#F15A24]">*</span>
            </label>

            <input
                type="text"
                id="kota_kabupaten_asal"
                name="kota_kabupaten_asal"
                required
                placeholder="Contoh: Kota Payakumbuh"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            >
        </div>

        {{-- Alamat Saat Ini --}}
        <div class="md:col-span-2">

            <div class="flex items-start gap-3">

                <input
                    type="checkbox"
                    id="alamat_sama_dengan_ktp"
                    name="alamat_sama_dengan_ktp"
                    value="1"
                    class="mt-1 h-4 w-4 rounded border-slate-300 text-[#17365D] focus:ring-[#17365D]"
                >

                <label
                    for="alamat_sama_dengan_ktp"
                    class="text-sm font-medium text-slate-700"
                >
                    Alamat Saat Ini Sama Dengan Alamat KTP
                </label>

            </div>

        </div>

        {{-- Alamat Lengkap Saat Ini --}}
        <div
            id="alamat_saat_ini_wrapper"
            class="md:col-span-2"
        >
            <label for="alamat_saat_ini" class="block text-sm font-medium text-slate-700">
                Alamat Lengkap Saat Ini
                <span class="text-[#F15A24]">*</span>
            </label>

            <textarea
                id="alamat_saat_ini"
                name="alamat_saat_ini"
                rows="3"
                required
                placeholder="Masukkan alamat lengkap tempat tinggal saat ini"
                class="mt-2 block w-full rounded-xl border border-slate-300 px-4 py-3 text-sm shadow-sm focus:border-[#17365D] focus:outline-none focus:ring-2 focus:ring-[#17365D]/10"
            ></textarea>
        </div>

    </div>
</section>


<script>
    document.addEventListener('DOMContentLoaded', function () {

        const checkbox = document.getElementById('alamat_sama_dengan_ktp');
        const alamatKtp = document.getElementById('alamat_ktp');
        const alamatSaatIniWrapper = document.getElementById('alamat_saat_ini_wrapper');
        const alamatSaatIni = document.getElementById('alamat_saat_ini');

        function updateAlamatSaatIni() {

            if (checkbox.checked) {

                alamatSaatIniWrapper.classList.add('hidden');

                alamatSaatIni.required = false;
                alamatSaatIni.value = '';

            } else {

                alamatSaatIniWrapper.classList.remove('hidden');

                alamatSaatIni.required = true;

            }
        }

        checkbox.addEventListener('change', updateAlamatSaatIni);

        updateAlamatSaatIni();

    });
</script>