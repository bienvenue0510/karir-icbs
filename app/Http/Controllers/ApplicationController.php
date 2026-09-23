<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Validation\Rule;

class ApplicationController extends Controller
{
    public function create(Request $request): View
    {
        $jobPosting = null;

        if ($request->filled('job_posting_id')) {
            $jobPosting = JobPosting::find(
                $request->input('job_posting_id')
            );
        }

        $selectedFormasi = $jobPosting?->formasi
            ?? $request->query('formasi');

        $selectedBidangStudi = $jobPosting?->formasi === 'Guru Bidang Studi'
            ? ($jobPosting->bagian ?? $jobPosting->bidang_studi)
            : $request->query('bidang_studi');

        $selectedBagian = $jobPosting?->formasi === 'Karyawan'
            ? $jobPosting->bagian
            : $request->query('bagian');

        $jobPostingId = $jobPosting?->id
            ?? $request->query('job_posting_id');

        return view(
            'applications.create',
            compact(
                'selectedFormasi',
                'selectedBidangStudi',
                'selectedBagian',
                'jobPostingId'
            )
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $jobPosting = null;

        if ($request->filled('job_posting_id')) {
            $jobPosting = JobPosting::find(
                $request->input('job_posting_id')
            );
        }

        /*
         * Gunakan pilihan pelamar sebagai sumber data utama.
         */
        $selectedFormasi = $request->input('formasi');
        $selectedBidangStudi = $request->input('bidang_studi');
        $selectedBagian = $request->input('bagian');

        $isGuru = $selectedFormasi === 'Guru Bidang Studi';
        $isKaryawan = $selectedFormasi === 'Karyawan';

        $validated = $request->validate([
            // Data Lamaran
            'job_posting_id' => [
                'nullable',
                'integer',
                'exists:job_postings,id',
            ],

            'formasi' => [
                'required',
                'string',
                'max:255',
                Rule::in([
                    'Guru Bidang Studi',
                    'Pembina Asrama (Musyrif)',
                    'Tenaga Kesehatan',
                    'Karyawan',
                    'Sekuriti',
                ]),
            ],

            'bidang_studi' => [
                Rule::requiredIf($isGuru),
                'nullable',
                'string',
                'max:255',
            ],

            'bagian' => [
                Rule::requiredIf($isKaryawan),
                'nullable',
                'string',
                'max:255',
            ],

            // Data Diri
            'name' => ['required', 'string', 'max:255'],
            'tempat_lahir' => ['required', 'string', 'max:255'],
            'tanggal_lahir' => ['required', 'date'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'jenis_kelamin' => ['required', 'string', 'max:50'],
            'status_perkawinan' => [
                'required',
                'in:Menikah,Belum Menikah,Duda/Janda',
            ],
            'alamat_ktp' => ['required', 'string'],
            'kota_kabupaten_asal' => [
                'required',
                'string',
                'max:255',
            ],
            'alamat_saat_ini' => ['nullable', 'string'],

            // Kualifikasi & Pendidikan
            'pendidikan_terakhir' => [
                'required',
                'string',
                'max:100',
            ],

            'nama_institusi_pendidikan' => [
                'required',
                'string',
                'max:255',
            ],

            'program_studi_pendidikan' => [
                'required',
                'string',
                'max:255',
            ],

            'ipk' => [
                'nullable',
                'numeric',
                'between:0,4',
                'regex:/^\d+(\.\d{1,2})?$/',
                Rule::requiredIf(function () use ($request) {
                    return $request->input('aktivitas_pendidikan') === 'Sudah menyelesaikan studi'
                        && in_array(
                            $request->input('pendidikan_terakhir'),
                            [
                                'Doktoral (S3)',
                                'Magister (S2)',
                                'Sarjana (S1)',
                                'Profesi',
                                'Diploma',
                            ],
                            true
                        );
                }),
            ],

            'tahun_penerbitan_ijazah' => [
                'required',
                'integer',
                'digits:4',
            ],

            'aktivitas_pendidikan' => [
                'required',
                'string',
            ],

            // Kualifikasi & Rekrutmen
            'rekrutmen_instansi_lain' => [
                'required',
                'string',
            ],

            'merokok' => [
                'required',
                'boolean',
            ],

            // Komitmen
            'komitmen_masa_tugas' => [
                'required',
                'string',
            ],

            'komitmen_tidak_mengikuti_seleksi_lain' => [
                'nullable',
                'string',
            ],

            // Pengalaman
            'kursus_pelatihan' => ['nullable', 'string'],
            'pengalaman_kerja' => ['nullable', 'string'],
            'pengalaman_organisasi' => ['nullable', 'string'],
            'prestasi' => ['nullable', 'string'],
            'alasan_bergabung' => ['nullable', 'string'],

            // Bahasa & Media Sosial
            'bahasa_asing' => ['nullable', 'array'],
            'bahasa_asing.*' => ['string', 'max:100'],
            'bahasa_asing_lainnya' => [
                'nullable',
                'string',
                'max:100',
            ],

            'facebook' => ['required', 'string', 'max:255'],
            'instagram' => ['required', 'string', 'max:255'],
            'tiktok' => ['required', 'string', 'max:255'],

            // Informasi Tambahan
            'riwayat_penyakit' => [
                'required',
                'string',
            ],

            'riwayat_kecelakaan' => [
                'required',
                'string',
            ],

            'kepemilikan_kendaraan' => [
                'nullable',
                'string',
                'max:255',
            ],

            // Pernyataan Kandidat
            'pernyataan_1' => ['accepted'],
            'pernyataan_2' => ['accepted'],
            'pernyataan_3' => ['accepted'],
            'pernyataan_4' => ['accepted'],

            'kesediaan_pembina_asrama' => [
                'required',
                'string',
                'max:255',
            ],

            // Berkas
            'foto_diri' => [
                'required',
                'file',
                'mimes:jpg,jpeg,png',
                'max:10240',
            ],

            'berkas_lamaran' => [
                'required',
                'file',
                'mimes:pdf',
                'max:10240',
            ],
        ]);

        /*
         * Tentukan apakah lamaran benar-benar terkait
         * dengan lowongan yang dipilih.
         */
        $matchedJobPostingId = null;

        if ($jobPosting) {
            $jobPostingFormasi = trim(
                (string) $jobPosting->formasi
            );

            $applicationFormasi = trim(
                (string) $validated['formasi']
            );

            $formasiMatch =
                $jobPostingFormasi === $applicationFormasi;

            $subgroupMatch = true;

            if ($jobPostingFormasi === 'Guru Bidang Studi') {
                $jobPostingBidangStudi = trim(
                    (string) (
                        $jobPosting->bagian
                        ?? $jobPosting->bidang_studi
                        ?? ''
                    )
                );

                $applicationBidangStudi = trim(
                    (string) (
                        $validated['bidang_studi']
                        ?? ''
                    )
                );

                $subgroupMatch =
                    $jobPostingBidangStudi === $applicationBidangStudi;
            }

            if ($jobPostingFormasi === 'Karyawan') {
                $jobPostingBagian = trim(
                    (string) (
                        $jobPosting->bagian
                        ?? ''
                    )
                );

                $applicationBagian = trim(
                    (string) (
                        $validated['bagian']
                        ?? ''
                    )
                );

                $subgroupMatch =
                    $jobPostingBagian === $applicationBagian;
            }

            if ($formasiMatch && $subgroupMatch) {
                $matchedJobPostingId = $jobPosting->id;
            }
        }

        /*
         * Jika pilihan pelamar berbeda dari lowongan awal,
         * job_posting_id tidak disimpan agar tidak masuk
         * hitungan pendaftar lowongan tersebut.
         */
        $validated['job_posting_id'] = $matchedJobPostingId;

        /*
         * Pastikan subgroup hanya tersimpan sesuai formasi.
         */
        if (!$isGuru) {
            $validated['bidang_studi'] = null;
        }

        if (!$isKaryawan) {
            $validated['bagian'] = null;
        }

        /*
         * Tentukan alamat saat ini.
         */
        $alamatSaatIni = $validated['alamat_saat_ini']
            ?? 'Alamat saat ini sama dengan KTP';

        $bahasaAsing = $validated['bahasa_asing'] ?? [];

        if (in_array('Other', $bahasaAsing, true)) {
            $bahasaAsing = array_values(
                array_filter(
                    $bahasaAsing,
                    fn ($bahasa) => $bahasa !== 'Other'
                )
            );

            if (!empty($validated['bahasa_asing_lainnya'])) {
                $bahasaAsing[] = trim(
                    $validated['bahasa_asing_lainnya']
                );
            }
        }

        /*
         * Tentukan subgroup lamaran.
         */
        $bidangStudi = $isGuru
            ? $validated['bidang_studi']
            : null;

        $bagian = $isKaryawan
            ? $validated['bagian']
            : null;

        /*
         * Generate kode lamaran.
         */
        $today = now()->format('Ymd');

        $lastApplication = Application::whereDate(
            'created_at',
            now()->toDateString()
        )
            ->latest('id')
            ->first();

        $sequence = $lastApplication
            ? ((int) substr(
                $lastApplication->application_code,
                -4
            )) + 1
            : 1;

        $applicationCode = 'APP-' . $today . '-' . str_pad(
            $sequence,
            4,
            '0',
            STR_PAD_LEFT
        );

        /*
         * Simpan data lamaran ke MariaDB.
         */
        $application = Application::create([
            'application_code' => $applicationCode,
            'job_posting_id' => $matchedJobPostingId,

            // Data Diri
            'name' => $validated['name'],
            'tempat_lahir' => $validated['tempat_lahir'],
            'tanggal_lahir' => $validated['tanggal_lahir'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'jenis_kelamin' => $validated['jenis_kelamin'],
            'status_perkawinan' =>
                $validated['status_perkawinan'],
            'alamat_ktp' => $validated['alamat_ktp'],
            'kota_kabupaten_asal' =>
                $validated['kota_kabupaten_asal'],
            'alamat_saat_ini' => $alamatSaatIni,

            // Data Lamaran
            'formasi' => $validated['formasi'],
            'bidang_studi' => $bidangStudi,
            'bagian' => $bagian,

            // Kualifikasi & Pendidikan
            'pendidikan_terakhir' =>
                $validated['pendidikan_terakhir'],

            'nama_institusi_pendidikan' =>
                $validated['nama_institusi_pendidikan'],

            'program_studi_pendidikan' =>
                $validated['program_studi_pendidikan'],

            'ipk' => $validated['ipk'] ?? null,

            'tahun_penerbitan_ijazah' =>
                $validated['tahun_penerbitan_ijazah'],

            'aktivitas_pendidikan' =>
                $validated['aktivitas_pendidikan'],

            // Kualifikasi & Rekrutmen
            'rekrutmen_instansi_lain' =>
                $validated['rekrutmen_instansi_lain'],

            'merokok' => $validated['merokok'],

            // Komitmen
            'komitmen_masa_tugas' =>
                $validated['komitmen_masa_tugas'] ?? null,

            'komitmen_tidak_mengikuti_seleksi_lain' =>
                $validated[
                    'komitmen_tidak_mengikuti_seleksi_lain'
                ] ?? null,

            // Pengalaman
            'kursus_pelatihan' =>
                $validated['kursus_pelatihan'] ?? null,

            'pengalaman_kerja' =>
                $validated['pengalaman_kerja'] ?? null,

            'pengalaman_organisasi' =>
                $validated['pengalaman_organisasi'] ?? null,

            'prestasi' =>
                $validated['prestasi'] ?? null,

            'alasan_bergabung' =>
                $validated['alasan_bergabung'] ?? null,

            // Bahasa & Media Sosial
            'bahasa_asing' => $bahasaAsing,

            'facebook' => $validated['facebook'],
            'instagram' => $validated['instagram'],
            'tiktok' => $validated['tiktok'],

            // Informasi Tambahan
            'riwayat_penyakit' =>
                $validated['riwayat_penyakit'],

            'riwayat_kecelakaan' =>
                $validated['riwayat_kecelakaan'],

            'kepemilikan_kendaraan' =>
                $validated['kepemilikan_kendaraan'] ?? null,

            // Pernyataan
            'pernyataan_kandidat' => true,

            'kesediaan_pembina_asrama' =>
                $validated['kesediaan_pembina_asrama'],
        ]);

        /*
         * Siapkan file foto diri.
         */
        $fotoDiri = $request->file('foto_diri');

        $safeName = Str::slug($validated['name']);

        $fotoExtension =
            $fotoDiri->getClientOriginalExtension();

        $fotoFileName =
            $applicationCode . '_' .
            $safeName .
            '_FOTO.' .
            $fotoExtension;

        /*
         * Simpan foto diri ke storage lokal.
         */
        $fotoPath = $fotoDiri->storeAs(
            'applications',
            $fotoFileName,
            'public'
        );

        /*
         * Siapkan file berkas lamaran.
         */
        $berkasLamaran = $request->file('berkas_lamaran');

        $berkasFileName =
            $applicationCode . '_' .
            $safeName .
            '.pdf';

        /*
         * Kirim seluruh data lamaran + foto + PDF
         * ke Google Apps Script.
         */
        try {
            $response = Http::asJson()
                ->timeout(120)
                ->post(
                    config('services.google_apps_script.url'),
                    [
                        // Security
                        'token' => config(
                            'services.google_apps_script.token'
                        ),

                        // Data Lamaran
                        'application_code' =>
                            $applicationCode,

                        'formasi' =>
                            $validated['formasi'],

                        'bidang_studi' =>
                            $bidangStudi,

                        'bagian' =>
                            $bagian,

                        // Data Diri
                        'name' => $validated['name'],

                        'tempat_lahir' =>
                            $validated['tempat_lahir'],

                        'tanggal_lahir' =>
                            $validated['tanggal_lahir'],

                        'email' => $validated['email'],

                        'phone' => $validated['phone'],

                        'jenis_kelamin' =>
                            $validated['jenis_kelamin'],

                        'status_perkawinan' =>
                            $validated['status_perkawinan'],

                        'alamat_ktp' =>
                            $validated['alamat_ktp'],

                        'kota_kabupaten_asal' =>
                            $validated[
                                'kota_kabupaten_asal'
                            ],

                        'alamat_saat_ini' =>
                            $alamatSaatIni,

                        // Kualifikasi & Pendidikan
                        'pendidikan_terakhir' =>
                            $validated[
                                'pendidikan_terakhir'
                            ],

                        'nama_institusi_pendidikan' =>
                            $validated[
                                'nama_institusi_pendidikan'
                            ],

                        'program_studi_pendidikan' =>
                            $validated[
                                'program_studi_pendidikan'
                            ],

                        'ipk' =>
                            $validated['ipk'] ?? null,

                        'tahun_penerbitan_ijazah' =>
                            $validated[
                                'tahun_penerbitan_ijazah'
                            ],

                        'aktivitas_pendidikan' =>
                            $validated[
                                'aktivitas_pendidikan'
                            ],

                        // Kualifikasi & Rekrutmen
                        'rekrutmen_instansi_lain' =>
                            $validated[
                                'rekrutmen_instansi_lain'
                            ],

                        'merokok' =>
                            $validated['merokok'],

                        // Komitmen
                        'komitmen_masa_tugas' =>
                            $validated[
                                'komitmen_masa_tugas'
                            ] ?? null,

                        'komitmen_tidak_mengikuti_seleksi_lain' =>
                            $validated[
                                'komitmen_tidak_mengikuti_seleksi_lain'
                            ] ?? null,

                        // Pengalaman
                        'kursus_pelatihan' =>
                            $validated[
                                'kursus_pelatihan'
                            ] ?? null,

                        'pengalaman_kerja' =>
                            $validated[
                                'pengalaman_kerja'
                            ] ?? null,

                        'pengalaman_organisasi' =>
                            $validated[
                                'pengalaman_organisasi'
                            ] ?? null,

                        'prestasi' =>
                            $validated['prestasi'] ?? null,

                        'alasan_bergabung' =>
                            $validated[
                                'alasan_bergabung'
                            ] ?? null,

                        // Bahasa & Media Sosial
                        'bahasa_asing' => $bahasaAsing,

                        'facebook' =>
                            $validated['facebook'],

                        'instagram' =>
                            $validated['instagram'],

                        'tiktok' =>
                            $validated['tiktok'],

                        // Informasi Tambahan
                        'riwayat_penyakit' =>
                            $validated[
                                'riwayat_penyakit'
                            ],

                        'riwayat_kecelakaan' =>
                            $validated[
                                'riwayat_kecelakaan'
                            ],

                        'kepemilikan_kendaraan' =>
                            $validated[
                                'kepemilikan_kendaraan'
                            ] ?? null,

                        // Pembina Asrama
                        'kesediaan_pembina_asrama' =>
                            $validated[
                                'kesediaan_pembina_asrama'
                            ],

                        // Pernyataan Kandidat
                        'pernyataan_kandidat' => true,

                        // Foto Diri
                        'foto_file_name' =>
                            $fotoFileName,

                        'foto_file_base64' =>
                            base64_encode(
                                $fotoDiri->get()
                            ),

                        // Berkas Lamaran
                        'file_name' =>
                            $berkasFileName,

                        'file_base64' =>
                            base64_encode(
                                $berkasLamaran->get()
                            ),
                    ]
                );

            $driveResult = $response->json();

            /*
             * Pastikan Apps Script benar-benar berhasil.
             */
            if (
                !$response->successful() ||
                !is_array($driveResult) ||
                !($driveResult['success'] ?? false)
            ) {
                Log::error(
                    'Google Apps Script gagal memproses lamaran.',
                    [
                        'application_code' =>
                            $applicationCode,

                        'status' =>
                            $response->status(),

                        'response' =>
                            $driveResult,

                        'body' =>
                            $response->body(),
                    ]
                );

                return redirect()
                    ->route('applications.create')
                    ->with(
                        'error',
                        'Data lamaran berhasil disimpan, tetapi berkas gagal dikirim ke Google Drive. Silakan hubungi admin.'
                    );
            }

            /*
             * Simpan referensi foto dan berkas lamaran
             * dari Google Drive ke MariaDB.
             */
            $application->update([
                // Pas Foto
                'foto_file_id' =>
                    $driveResult[
                        'foto_file_id'
                    ] ?? null,

                'foto_file_url' =>
                    $driveResult[
                        'foto_file_url'
                    ] ?? null,

                // Foto lokal untuk Admin Panel
                'foto_path' => $fotoPath,

                // Berkas PDF
                'drive_file_id' =>
                    $driveResult[
                        'file_id'
                    ] ?? null,

                'drive_file_url' =>
                    $driveResult[
                        'file_url'
                    ] ?? null,
            ]);
        } catch (\Throwable $e) {
            Log::error(
                'Gagal mengirim data ke Google Apps Script.',
                [
                    'application_code' =>
                        $applicationCode,

                    'error' =>
                        $e->getMessage(),
                ]
            );

            return redirect()
                ->route('applications.create')
                ->with(
                    'error',
                    'Data lamaran berhasil disimpan, tetapi terjadi kendala saat mengirim berkas. Silakan hubungi admin.'
                );
        }

        return redirect()
            ->route('applications.create')
            ->with(
                'success',
                'Terimakasih telah mengisi formulir rekrutmen pegawai ICBS Payakumbuh, panggilan wawancara bisa dilakukan sewaktu-waktu bila tersedia lowongan dan pelamar memenuhi kualifikasi yang dibutuhkan (Info Lanjut: 085297487511)'
            );
    }
}