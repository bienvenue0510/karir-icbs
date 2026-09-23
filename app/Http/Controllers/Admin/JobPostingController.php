<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobPostingController extends Controller
{
    /* Formasi */
    private function formasiOptions(): array
    {
        return [
            'Guru Bidang Studi',
            'Pembina Asrama (Musyrif)',
            'Tenaga Kesehatan',
            'Karyawan',
            'Sekuriti',
        ];
    }

    /* Bidang Studi */
    private function bidangStudiOptions(): array
    {
        return [
            'Aqidah',
            'Bahasa Arab',
            'Bahasa Jepang',
            'Bahasa Indonesia',
            'Bahasa Inggris',
            'Budaya Alam Minangkabau',
            'Bimbingan Konseling',
            'Biologi',
            'Ekonomi',
            'Fiqh',
            'Fisika',
            'Geografi',
            'Hadist',
            'Informatika',
            'IPA',
            'IPS',
            'Kimia',
            'Matematika',
            'Muhadatsah',
            'Nahwu',
            'PAI',
            'Pendidikan Kewarganegaraan',
            'Penjaskes',
            'Sejarah',
            'Seni Budaya',
            'Shorof',
            'Sosiologi',
            'Tafsir',
            'Tahfidz',
            'Tarikh',
            'Ulum Hadist',
            'Ulum Tafsir',
            'Ushul Fiqih',
        ];
    }

    /* Bagian Karyawan */
    private function bagianKaryawanOptions(): array
    {
        return [
            'Keuangan',
            'Bendahara BOS',
            'Tata Usaha Sekolah',
            'Pustakawan',
            'Staf Administrasi',
        ];
    }

    /* Deskripsi Pekerjaan */
    private function deskripsiPekerjaan(): array
    {
        return [
            'formasi' => [
                'Pembina Asrama (Musyrif)' =>
                    'Mendampingi dan membina santri dalam kehidupan sehari-hari di asrama, membangun kedisiplinan dan kemandirian, memberikan keteladanan, serta mendukung pembentukan karakter Islami santri.',

                'Tenaga Kesehatan' =>
                    'Memberikan pelayanan kesehatan kepada santri dan pegawai, melakukan pemeriksaan dan pemantauan kondisi kesehatan, menangani keluhan kesehatan awal, serta mendukung pelaksanaan layanan kesehatan di lingkungan ICBS.',

                'Sekuriti' =>
                    'Menjaga keamanan dan ketertiban lingkungan ICBS, melakukan pengawasan terhadap area dan aktivitas di lingkungan kerja, serta memastikan keamanan santri, pegawai, fasilitas, dan kegiatan berlangsung dengan tertib.',
            ],

            'guru' => [
                'default' =>
                    'Melaksanakan pembelajaran {bidang_studi} sesuai kurikulum ICBS, membimbing dan mengevaluasi perkembangan belajar santri, serta mendukung pembentukan karakter Islami dan pencapaian akademik santri.',
            ],

            'karyawan' => [
                'Keuangan' =>
                    'Mengelola administrasi dan pencatatan keuangan sesuai prosedur, membantu proses transaksi dan pelaporan, serta memastikan administrasi keuangan tersusun dengan tertib dan akurat.',

                'Bendahara BOS' =>
                    'Mengelola administrasi dana BOS, melakukan pencatatan dan pelaporan penggunaan dana, serta memastikan pengelolaan administrasi BOS berjalan sesuai ketentuan yang berlaku.',

                'Tata Usaha Sekolah' =>
                    'Mengelola administrasi sekolah, dokumen, surat-menyurat, dan pelayanan administrasi untuk mendukung kelancaran operasional sekolah.',

                'Pustakawan' =>
                    'Mengelola koleksi dan administrasi perpustakaan, melayani kebutuhan informasi santri dan pegawai, serta menciptakan layanan perpustakaan yang tertib dan mendukung kegiatan pembelajaran.',

                'Staf Administrasi' =>
                    'Melaksanakan pekerjaan administrasi sesuai kebutuhan unit kerja, mengelola dokumen dan data, serta mendukung kelancaran operasional dan pelayanan administrasi ICBS.',
            ],
        ];
    }

    /* Data Deskripsi */
    private function deskripsiFormasi(): array
    {
        $deskripsi = $this->deskripsiPekerjaan();

        $hasil = $deskripsi['formasi'];

        foreach ($this->bidangStudiOptions() as $bidangStudi) {
            $hasil['Guru Bidang Studi|' . $bidangStudi] = str_replace(
                '{bidang_studi}',
                $bidangStudi,
                $deskripsi['guru']['default']
            );
        }

        foreach ($deskripsi['karyawan'] as $bagian => $text) {
            $hasil['Karyawan|' . $bagian] = $text;
        }

        return $hasil;
    }

    public function index(): View
    {
        $jobPostings = JobPosting::withCount('applications')
            ->latest()
            ->paginate(10);

        return view(
            'admin.job-postings.index',
            compact('jobPostings')
        );
    }

    public function create(): View
    {
        $formasiOptions = $this->formasiOptions();
        $bidangStudiOptions = $this->bidangStudiOptions();
        $bagianKaryawanOptions = $this->bagianKaryawanOptions();
        $deskripsiFormasi = $this->deskripsiFormasi();

        return view(
            'admin.job-postings.create',
            compact(
                'formasiOptions',
                'bidangStudiOptions',
                'bagianKaryawanOptions',
                'deskripsiFormasi'
            )
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'formasi' => [
                'required',
                'string',
                'in:Guru Bidang Studi,Pembina Asrama (Musyrif),Tenaga Kesehatan,Karyawan,Sekuriti',
            ],

            'bagian' => [
                'nullable',
                'string',
                'max:255',
            ],

            'deskripsi' => [
                'required',
                'string',
            ],

            'opened_at' => [
                'required',
                'date',
            ],

            'closed_at' => [
                'required',
                'date',
                'after_or_equal:opened_at',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        if ($validated['formasi'] === 'Guru Bidang Studi') {
            $request->validate([
                'bagian' => [
                    'required',
                    'string',
                    'in:Aqidah,Bahasa Arab,Bahasa Jepang,Bahasa Indonesia,Bahasa Inggris,Budaya Alam Minangkabau,Bimbingan Konseling,Biologi,Ekonomi,Fiqh,Fisika,Geografi,Hadist,Informatika,IPA,IPS,Kimia,Matematika,Muhadatsah,Nahwu,PAI,Pendidikan Kewarganegaraan,Penjaskes,Sejarah,Seni Budaya,Shorof,Sosiologi,Tafsir,Tahfidz,Tarikh,Ulum Hadist,Ulum Tafsir,Ushul Fiqih',
                ],
            ]);
        }

        if ($validated['formasi'] === 'Karyawan') {
            $request->validate([
                'bagian' => [
                    'required',
                    'string',
                    'in:Keuangan,Bendahara BOS,Tata Usaha Sekolah,Pustakawan,Staf Administrasi',
                ],
            ]);
        }

        if (
            in_array(
                $validated['formasi'],
                [
                    'Pembina Asrama (Musyrif)',
                    'Tenaga Kesehatan',
                    'Sekuriti',
                ],
                true
            )
        ) {
            $validated['bagian'] = null;
        }

        JobPosting::create($validated);

        return redirect()
            ->route('lowongan.index')
            ->with(
                'success',
                'Lowongan berhasil ditambahkan.'
            );
    }

    public function edit(JobPosting $lowongan): View
    {
        $jobPosting = $lowongan;

        $formasiOptions = $this->formasiOptions();
        $bidangStudiOptions = $this->bidangStudiOptions();
        $bagianKaryawanOptions = $this->bagianKaryawanOptions();
        $deskripsiFormasi = $this->deskripsiFormasi();

        return view(
            'admin.job-postings.edit',
            compact(
                'jobPosting',
                'formasiOptions',
                'bidangStudiOptions',
                'bagianKaryawanOptions',
                'deskripsiFormasi'
            )
        );
    }

    public function update(
        Request $request,
        JobPosting $lowongan
    ): RedirectResponse {
        $validated = $request->validate([
            'formasi' => [
                'required',
                'string',
                'in:Guru Bidang Studi,Pembina Asrama (Musyrif),Tenaga Kesehatan,Karyawan,Sekuriti',
            ],

            'bagian' => [
                'nullable',
                'string',
                'max:255',
            ],

            'deskripsi' => [
                'required',
                'string',
            ],

            'opened_at' => [
                'required',
                'date',
            ],

            'closed_at' => [
                'required',
                'date',
                'after_or_equal:opened_at',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        if ($validated['formasi'] === 'Guru Bidang Studi') {
            $request->validate([
                'bagian' => [
                    'required',
                    'string',
                    'in:Aqidah,Bahasa Arab,Bahasa Jepang,Bahasa Indonesia,Bahasa Inggris,Budaya Alam Minangkabau,Bimbingan Konseling,Biologi,Ekonomi,Fiqh,Fisika,Geografi,Hadist,Informatika,IPA,IPS,Kimia,Matematika,Muhadatsah,Nahwu,PAI,Pendidikan Kewarganegaraan,Penjaskes,Sejarah,Seni Budaya,Shorof,Sosiologi,Tafsir,Tahfidz,Tarikh,Ulum Hadist,Ulum Tafsir,Ushul Fiqih',
                ],
            ]);
        }

        if ($validated['formasi'] === 'Karyawan') {
            $request->validate([
                'bagian' => [
                    'required',
                    'string',
                    'in:Keuangan,Bendahara BOS,Tata Usaha Sekolah,Pustakawan,Staf Administrasi',
                ],
            ]);
        }

        if (
            in_array(
                $validated['formasi'],
                [
                    'Pembina Asrama (Musyrif)',
                    'Tenaga Kesehatan',
                    'Sekuriti',
                ],
                true
            )
        ) {
            $validated['bagian'] = null;
        }

        $lowongan->update($validated);

        return redirect()
            ->route('lowongan.index')
            ->with(
                'success',
                'Lowongan berhasil diperbarui.'
            );
    }

    public function destroy(
        JobPosting $lowongan
    ): RedirectResponse {
        $lowongan->delete();

        return redirect()
            ->route('lowongan.index')
            ->with(
                'success',
                'Lowongan berhasil dihapus.'
            );
    }
}