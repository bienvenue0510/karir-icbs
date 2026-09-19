<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JobPostingController extends Controller
{
    private function formasiOptions(): array
    {
        return [
            'Guru Bidang Studi',
            'Pembina Asrama (Musyrif)',
            'Tenaga Kesehatan',
            'Karyawan',
        ];
    }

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

    private function deskripsiFormasi(): array
    {
        return [
            'Guru Bidang Studi' =>
                'Menjadi bagian dari tim pendidik ICBS dalam melaksanakan pembelajaran sesuai bidang studi, membimbing santri, serta mendukung tercapainya tujuan pendidikan ICBS.',

            'Pembina Asrama (Musyrif)' =>
                'Mendampingi dan membina santri dalam kehidupan sehari-hari di asrama, membangun kedisiplinan, memberikan keteladanan, serta mendukung pembentukan karakter Islami.',

            'Tenaga Kesehatan' =>
                'Memberikan pelayanan kesehatan kepada santri dan pegawai, melakukan pemantauan kondisi kesehatan, serta mendukung pelaksanaan layanan kesehatan di lingkungan ICBS.',

            'Karyawan' =>
                'Mendukung pelaksanaan operasional ICBS sesuai bidang tugas yang diberikan serta membantu memastikan kegiatan dan pelayanan berjalan dengan baik.',
        ];
    }

    public function index(): View
    {
        $jobPostings = JobPosting::latest()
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
        $deskripsiFormasi = $this->deskripsiFormasi();

        return view(
            'admin.job-postings.create',
            compact(
                'formasiOptions',
                'bidangStudiOptions',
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
                'in:Guru Bidang Studi,Pembina Asrama (Musyrif),Tenaga Kesehatan,Karyawan',
            ],

            'bidang_studi' => [
                'nullable',
                'string',
                'in:Aqidah,Bahasa Arab,Bahasa Jepang,Bahasa Indonesia,Bahasa Inggris,Budaya Alam Minangkabau,Bimbingan Konseling,Biologi,Ekonomi,Fiqh,Fisika,Geografi,Hadist,Informatika,IPA,IPS,Kimia,Matematika,Muhadatsah,Nahwu,PAI,Pendidikan Kewarganegaraan,Penjaskes,Sejarah,Seni Budaya,Shorof,Sosiologi,Tafsir,Tahfidz,Tarikh,Ulum Hadist,Ulum Tafsir,Ushul Fiqih',
                'required_if:formasi,Guru Bidang Studi',
            ],

            'deskripsi' => [
                'required',
                'string',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        if ($validated['formasi'] !== 'Guru Bidang Studi') {
            $validated['bidang_studi'] = null;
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
        $deskripsiFormasi = $this->deskripsiFormasi();

        return view(
            'admin.job-postings.edit',
            compact(
                'jobPosting',
                'formasiOptions',
                'bidangStudiOptions',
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
                'in:Guru Bidang Studi,Pembina Asrama (Musyrif),Tenaga Kesehatan,Karyawan',
            ],

            'bidang_studi' => [
                'nullable',
                'string',
                'in:Aqidah,Bahasa Arab,Bahasa Jepang,Bahasa Indonesia,Bahasa Inggris,Budaya Alam Minangkabau,Bimbingan Konseling,Biologi,Ekonomi,Fiqh,Fisika,Geografi,Hadist,Informatika,IPA,IPS,Kimia,Matematika,Muhadatsah,Nahwu,PAI,Pendidikan Kewarganegaraan,Penjaskes,Sejarah,Seni Budaya,Shorof,Sosiologi,Tafsir,Tahfidz,Tarikh,Ulum Hadist,Ulum Tafsir,Ushul Fiqih',
                'required_if:formasi,Guru Bidang Studi',
            ],

            'deskripsi' => [
                'required',
                'string',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ]);

        if ($validated['formasi'] !== 'Guru Bidang Studi') {
            $validated['bidang_studi'] = null;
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