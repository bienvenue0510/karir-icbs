{{-- Detail Kandidat --}}
<tr
    id="candidate-detail-{{ $application->id }}"
    class="hidden"
>

    <td
        colspan="10"
        class="p-0"
    >

        <div class="w-full min-w-0 max-w-full bg-slate-50">

            {{-- Detail Header --}}
            <div class="border-b border-slate-200 bg-white px-4 py-5 sm:px-6">

                <div class="flex min-w-0 flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">

                    <div class="min-w-0">

                        <p class="text-xs font-semibold uppercase tracking-[0.15em] text-[#F15A24]">
                            Detail Kandidat
                        </p>

                        <h3 class="mt-1 break-words text-xl font-bold text-[#17365D]">
                            {{ $application->name }}
                        </h3>

                        <p
                            data-print-hidden
                            class="mt-1 text-sm text-slate-400"
                        >
                            {{ $application->application_code }}
                        </p>

                    </div>


                    {{-- Tombol --}}
                    <div class="flex w-full flex-wrap gap-2 xl:w-auto">

                        @if ($application->drive_file_url)

                            <a
                                href="{{ $application->drive_file_url }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="inline-flex min-w-[100px] flex-1 items-center justify-center rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-[#17365D] transition hover:bg-slate-50 sm:flex-none"
                            >
                                Lihat Berkas
                            </a>

                        @endif


                        <button
                            type="button"
                            onclick="printCandidate({{ $application->id }})"
                            class="inline-flex min-w-[75px] flex-1 items-center justify-center rounded-xl bg-[#F15A24] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#D94D1D] sm:flex-none"
                        >
                            Print
                        </button>


                        <form
                            method="POST"
                            action="{{ route('admin.applications.destroy', $application) }}"
                            class="min-w-[75px] flex-1 sm:flex-none"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data kandidat {{ addslashes($application->name) }}? Data di sistem admin akan dihapus. Berkas di Google Drive tidak akan dihapus.');"
                        >

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-red-600 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-red-700"
                            >
                                Hapus
                            </button>

                        </form>


                        <button
                            type="button"
                            onclick="toggleCandidate({{ $application->id }})"
                            class="inline-flex min-w-[95px] flex-1 items-center justify-center rounded-xl bg-[#17365D] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-[#102A48] sm:flex-none"
                        >
                            Tutup Detail
                        </button>

                    </div>

                </div>

            </div>


            {{-- Detail Content --}}
            <div class="w-full min-w-0 p-3 sm:p-5 lg:p-6">

                {{-- Data Pribadi --}}
                <section class="candidate-section w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                    <div class="border-b border-slate-200 px-5 py-4">

                        <h4 class="font-semibold text-[#17365D]">
                            Data Pribadi
                        </h4>

                    </div>


                    {{-- Informasi --}}
                    <div class="grid min-w-0 grid-cols-1 gap-6 p-5 lg:grid-cols-[minmax(0,1fr)_150px]">

                        <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 sm:grid-cols-2">

                            <div class="min-w-0">

                                <p class="text-xs font-medium text-slate-400">
                                    Nama Lengkap
                                </p>

                                <p class="mt-1 break-words text-sm font-semibold text-slate-700">
                                    {{ $application->name ?: '-' }}
                                </p>

                            </div>


                            <div class="min-w-0">

                                <p class="text-xs font-medium text-slate-400">
                                    Jenis Kelamin
                                </p>

                                <p class="mt-1 break-words text-sm text-slate-700">
                                    {{ $application->jenis_kelamin ?: '-' }}
                                </p>

                            </div>


                            <div class="min-w-0">

                                <p class="text-xs font-medium text-slate-400">
                                    Tempat, Tanggal Lahir
                                </p>

                                <p class="mt-1 break-words text-sm text-slate-700">

                                    {{ $application->tempat_lahir ?: '-' }},

                                    {{ $application->tanggal_lahir
                                        ? $application->tanggal_lahir->format('d F Y')
                                        : '-' }}

                                </p>

                            </div>


                            <div class="min-w-0">

                                <p class="text-xs font-medium text-slate-400">
                                    Status Perkawinan
                                </p>

                                <p class="mt-1 break-words text-sm text-slate-700">
                                    {{ $application->status_perkawinan ?: '-' }}
                                </p>

                            </div>


                            <div class="min-w-0">

                                <p class="text-xs font-medium text-slate-400">
                                    Email
                                </p>

                                <p class="mt-1 break-all text-sm text-slate-700">
                                    {{ $application->email ?: '-' }}
                                </p>

                            </div>


                            <div class="min-w-0">

                                <p class="text-xs font-medium text-slate-400">
                                    No. HP
                                </p>

                                <p class="mt-1 break-words text-sm text-slate-700">
                                    {{ $application->phone ?: '-' }}
                                </p>

                            </div>


                            <div class="min-w-0 sm:col-span-2">

                                <p class="text-xs font-medium text-slate-400">
                                    Alamat KTP
                                </p>

                                <p class="mt-1 break-words text-sm leading-6 text-slate-700">
                                    {{ $application->alamat_ktp ?: '-' }}
                                </p>

                            </div>


                            <div class="min-w-0">

                                <p class="text-xs font-medium text-slate-400">
                                    Kota/Kabupaten Asal
                                </p>

                                <p class="mt-1 break-words text-sm text-slate-700">
                                    {{ $application->kota_kabupaten_asal ?: '-' }}
                                </p>

                            </div>


                            <div class="min-w-0">

                                <p class="text-xs font-medium text-slate-400">
                                    Alamat Saat Ini
                                </p>

                                <p class="mt-1 break-words text-sm leading-6 text-slate-700">
                                    {{ $application->alamat_saat_ini ?: '-' }}
                                </p>

                            </div>

                        </div>


                        {{-- Foto --}}
                        <div class="flex items-start justify-center lg:justify-end">

                            @if ($application->foto_path)

                                <div class="w-full max-w-[150px] overflow-hidden rounded-2xl border border-slate-200 bg-white">

                                    <img
                                        src="{{ asset('storage/' . $application->foto_path) }}"
                                        alt="Foto {{ $application->name }}"
                                        class="block aspect-[3/4] w-full object-contain"
                                    >

                                </div>

                            @else

                                <div class="flex aspect-[3/4] w-full max-w-[150px] items-center justify-center rounded-2xl border border-slate-200 bg-slate-100 text-center text-xs font-medium text-slate-400">
                                    Foto tidak tersedia
                                </div>

                            @endif

                        </div>

                    </div>

                </section>


                {{-- Data Lamaran --}}
                <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                    <div class="border-b border-slate-200 px-5 py-4">

                        <h4 class="font-semibold text-[#17365D]">
                            Data Lamaran
                        </h4>

                    </div>


                    <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2">

                        {{-- Formasi --}}
                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Formasi
                            </p>

                            <p class="mt-1 break-words text-sm text-slate-700">
                                {{ $application->formasi ?: '-' }}
                            </p>

                        </div>


                        {{-- Bidang Studi Guru --}}
                        @if ($application->formasi === 'Guru Bidang Studi')

                            <div class="min-w-0">

                                <p class="text-xs font-medium text-slate-400">
                                    Bidang Studi
                                </p>

                                <p class="mt-1 break-words text-sm text-slate-700">
                                    {{ $application->bidang_studi ?: '-' }}
                                </p>

                            </div>


                        {{-- Bagian Karyawan --}}
                        @elseif ($application->formasi === 'Karyawan')

                            <div class="min-w-0">

                                <p class="text-xs font-medium text-slate-400">
                                    Bagian
                                </p>

                                <p class="mt-1 break-words text-sm text-slate-700">
                                    {{ $application->bagian ?: '-' }}
                                </p>

                            </div>

                        @endif

                    </div>

                </section>


                {{-- Pendidikan --}}
                <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                    <div class="border-b border-slate-200 px-5 py-4">

                        <h4 class="font-semibold text-[#17365D]">
                            Pendidikan
                        </h4>

                    </div>


                    <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2">

                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Pendidikan Terakhir
                            </p>

                            <p class="mt-1 break-words text-sm text-slate-700">
                                {{ $application->pendidikan_terakhir ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Institusi Pendidikan
                            </p>

                            <p class="mt-1 break-words text-sm text-slate-700">
                                {{ $application->nama_institusi_pendidikan ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Program Studi / Jurusan
                            </p>

                            <p class="mt-1 break-words text-sm text-slate-700">
                                {{ $application->program_studi_pendidikan ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                IPK
                            </p>

                            <p class="mt-1 text-sm text-slate-700">
                                {{ $application->ipk ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Tahun Penerbitan Ijazah
                            </p>

                            <p class="mt-1 text-sm text-slate-700">
                                {{ $application->tahun_penerbitan_ijazah ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Aktivitas Pendidikan
                            </p>

                            <p class="mt-1 break-words text-sm text-slate-700">
                                {{ $application->aktivitas_pendidikan ?: '-' }}
                            </p>

                        </div>

                    </div>

                </section>


                {{-- Kualifikasi --}}
                <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                    <div class="border-b border-slate-200 px-5 py-4">

                        <h4 class="font-semibold text-[#17365D]">
                            Kualifikasi & Rekrutmen
                        </h4>

                    </div>


                    <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2">

                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Rekrutmen di Instansi Lain
                            </p>

                            <p class="mt-1 break-words text-sm leading-6 text-slate-700">
                                {{ $application->rekrutmen_instansi_lain ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Merokok
                            </p>

                            <p class="mt-1 text-sm text-slate-700">
                                {{ $application->merokok ? 'Ya' : 'Tidak' }}
                            </p>

                        </div>

                    </div>

                </section>


                {{-- Komitmen --}}
                <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                    <div class="border-b border-slate-200 px-5 py-4">

                        <h4 class="font-semibold text-[#17365D]">
                            Komitmen
                        </h4>

                    </div>


                    <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2">

                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Masa Tugas
                            </p>

                            <p class="mt-1 break-words text-sm leading-6 text-slate-700">
                                {{ $application->komitmen_masa_tugas ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Tidak Mengikuti Seleksi Lain
                            </p>

                            <p class="mt-1 break-words text-sm leading-6 text-slate-700">
                                {{ $application->komitmen_tidak_mengikuti_seleksi_lain ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Kesediaan Menjadi Pembina Asrama
                            </p>

                            <p class="mt-1 break-words text-sm leading-6 text-slate-700">
                                {{ $application->kesediaan_pembina_asrama ?: '-' }}
                            </p>

                        </div>

                    </div>

                </section>


                {{-- Pengalaman & Prestasi --}}
                <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                    <div class="border-b border-slate-200 px-5 py-4">

                        <h4 class="font-semibold text-[#17365D]">
                            Pengalaman & Prestasi
                        </h4>

                    </div>


                    <div class="space-y-5 p-5">

                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Kursus / Pelatihan
                            </p>

                            <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                {{ $application->kursus_pelatihan ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Pengalaman Kerja
                            </p>

                            <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                {{ $application->pengalaman_kerja ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Pengalaman Organisasi
                            </p>

                            <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                {{ $application->pengalaman_organisasi ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Prestasi
                            </p>

                            <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                {{ $application->prestasi ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Alasan Bergabung
                            </p>

                            <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                {{ $application->alasan_bergabung ?: '-' }}
                            </p>

                        </div>

                    </div>

                </section>


                {{-- Bahasa & Sosial Media --}}
                <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                    <div class="border-b border-slate-200 px-5 py-4">

                        <h4 class="font-semibold text-[#17365D]">
                            Bahasa & Media Sosial
                        </h4>

                    </div>


                    <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2">

                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Bahasa Asing
                            </p>

                            <p class="mt-1 break-words text-sm leading-6 text-slate-700">

                                @if (is_array($application->bahasa_asing) && count($application->bahasa_asing))

                                    {{ implode(', ', $application->bahasa_asing) }}

                                @else

                                    -

                                @endif

                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Facebook
                            </p>

                            <p class="mt-1 break-all text-sm text-slate-700">
                                {{ $application->facebook ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Instagram
                            </p>

                            <p class="mt-1 break-all text-sm text-slate-700">
                                {{ $application->instagram ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                TikTok
                            </p>

                            <p class="mt-1 break-all text-sm text-slate-700">
                                {{ $application->tiktok ?: '-' }}
                            </p>

                        </div>

                    </div>

                </section>


                {{-- Informasi Tambahan --}}
                <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                    <div class="border-b border-slate-200 px-5 py-4">

                        <h4 class="font-semibold text-[#17365D]">
                            Informasi Tambahan
                        </h4>

                    </div>


                    <div class="grid min-w-0 grid-cols-1 gap-x-8 gap-y-5 p-5 sm:grid-cols-2">

                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Riwayat Penyakit
                            </p>

                            <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                {{ $application->riwayat_penyakit ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Riwayat Kecelakaan
                            </p>

                            <p class="mt-1 whitespace-pre-line break-words text-sm leading-6 text-slate-700">
                                {{ $application->riwayat_kecelakaan ?: '-' }}
                            </p>

                        </div>


                        <div class="min-w-0">

                            <p class="text-xs font-medium text-slate-400">
                                Kepemilikan Kendaraan
                            </p>

                            <p class="mt-1 break-words text-sm text-slate-700">
                                {{ $application->kepemilikan_kendaraan ?: '-' }}
                            </p>

                        </div>

                    </div>

                </section>


                {{-- Pernyataan --}}
                <section class="candidate-section mt-5 w-full min-w-0 overflow-hidden rounded-2xl border border-slate-200 bg-white">

                    <div class="border-b border-slate-200 px-5 py-4">

                        <h4 class="font-semibold text-[#17365D]">
                            Pernyataan Kandidat
                        </h4>

                    </div>


                    <div class="p-5">

                        <div class="flex min-w-0 flex-col gap-3 rounded-xl bg-slate-50 px-4 py-4 sm:flex-row sm:items-center sm:justify-between">

                            <p class="break-words text-sm leading-6 text-slate-600">
                                Kandidat menyatakan seluruh data yang diberikan benar.
                            </p>


                            @if ($application->pernyataan_kandidat)

                                <span class="w-fit shrink-0 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-600">
                                    Disetujui
                                </span>

                            @else

                                <span class="w-fit shrink-0 rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-600">
                                    Belum Disetujui
                                </span>

                            @endif

                        </div>

                    </div>

                </section>


                {{-- Detail Footer --}}
                <div class="mt-5 flex flex-col gap-2 border-t border-slate-200 pt-4 text-xs text-slate-400 sm:flex-row sm:items-center sm:justify-between">

                    <span
                        data-print-hidden
                        class="break-all"
                    >
                        {{ $application->application_code }}
                    </span>

                    <span>
                        Data kandidat — Karir ICBS
                    </span>

                </div>

            </div>

        </div>

    </td>

</tr>