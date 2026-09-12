<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function create(): View
    {
        return view('applications.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            // Data Lamaran
            'formasi' => ['required', 'string', 'max:255'],
            'bidang_studi' => ['nullable', 'string', 'max:255'],

            // Data Diri
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'jenis_kelamin' => ['required', 'string', 'max:50'],

            // Kualifikasi
            'pendidikan_terakhir' => ['required', 'string', 'max:100'],
            'aktivitas_pendidikan' => ['nullable', 'string'],
            'rekrutmen_instansi_lain' => ['nullable', 'string'],
            'merokok' => ['nullable', 'boolean'],

            // Komitmen
            'komitmen_masa_tugas' => ['required', 'string'],
            'komitmen_tidak_mengikuti_seleksi_lain' => ['nullable', 'string'],

            // Pengalaman
            'kursus_pelatihan' => ['nullable', 'string'],
            'pengalaman_kerja' => ['nullable', 'string'],
            'pengalaman_organisasi' => ['nullable', 'string'],
            'prestasi' => ['nullable', 'string'],
            'alasan_bergabung' => ['nullable', 'string'],

            // Bahasa & Media Sosial
            'bahasa_asing' => ['nullable', 'array'],
            'bahasa_asing.*' => ['string', 'max:100'],
            'bahasa_asing_lainnya' => ['nullable', 'string', 'max:100'],
            'facebook' => ['required', 'string', 'max:255'],
            'instagram' => ['required', 'string', 'max:255'],
            'tiktok' => ['required', 'string', 'max:255'],

            // Informasi Tambahan
            'riwayat_penyakit' => ['nullable', 'string'],
            'riwayat_kecelakaan' => ['nullable', 'string'],
            'kepemilikan_kendaraan' => ['nullable', 'string', 'max:255'],

            // Pernyataan Kandidat
            'pernyataan_1' => ['accepted'],
            'pernyataan_2' => ['accepted'],
            'pernyataan_3' => ['accepted'],
            'pernyataan_4' => ['accepted'],
            'kesediaan_pembina_asrama' => ['nullable', 'string', 'max:255'],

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

            // Data Diri
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'jenis_kelamin' => $validated['jenis_kelamin'],

            // Data Lamaran
            'formasi' => $validated['formasi'],
            'bidang_studi' => $validated['bidang_studi'] ?? null,

            // Kualifikasi
            'pendidikan_terakhir' =>
                $validated['pendidikan_terakhir'],

            'aktivitas_pendidikan' =>
                $validated['aktivitas_pendidikan'] ?? null,

            'rekrutmen_instansi_lain' =>
                $validated['rekrutmen_instansi_lain'] ?? null,

            'merokok' =>
                $validated['merokok'] ?? null,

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
                $validated['riwayat_penyakit'] ?? null,

            'riwayat_kecelakaan' =>
                $validated['riwayat_kecelakaan'] ?? null,

            'kepemilikan_kendaraan' =>
                $validated['kepemilikan_kendaraan'] ?? null,

            // Pernyataan
            'pernyataan_kandidat' => true,

            'kesediaan_pembina_asrama' =>
                $validated['kesediaan_pembina_asrama'] ?? null,
        ]);

        /*
         * Siapkan file foto diri.
         */
        $fotoDiri = $request->file('foto_diri');

        $safeName = Str::slug($validated['name']);

        $fotoExtension = $fotoDiri->getClientOriginalExtension();

        $fotoFileName =
            $applicationCode . '_' .
            $safeName .
            '_FOTO.' .
            $fotoExtension;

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
         *
         * Apps Script menangani:
         * - Foto diri → Google Drive
         * - Berkas lamaran → Google Drive
         * - Data pelamar → Google Sheets
         */
        try {
            $response = Http::timeout(120)
                ->post(
                    config('services.google_apps_script.url'),
                    [
                        // Security
                        'token' => config(
                            'services.google_apps_script.token'
                        ),

                        // Data Lamaran
                        'application_code' => $applicationCode,
                        'formasi' => $validated['formasi'],
                        'bidang_studi' =>
                            $validated['bidang_studi'] ?? null,

                        // Data Diri
                        'name' => $validated['name'],
                        'email' => $validated['email'],
                        'phone' => $validated['phone'],
                        'jenis_kelamin' =>
                            $validated['jenis_kelamin'],

                        // Kualifikasi
                        'pendidikan_terakhir' =>
                            $validated['pendidikan_terakhir'],

                        'aktivitas_pendidikan' =>
                            $validated['aktivitas_pendidikan'] ?? null,

                        'rekrutmen_instansi_lain' =>
                            $validated['rekrutmen_instansi_lain'] ?? null,

                        'merokok' =>
                            $validated['merokok'] ?? null,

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
                            $validated['riwayat_penyakit'] ?? null,

                        'riwayat_kecelakaan' =>
                            $validated['riwayat_kecelakaan'] ?? null,

                        'kepemilikan_kendaraan' =>
                            $validated['kepemilikan_kendaraan'] ?? null,

                        // Pembina Asrama
                        'kesediaan_pembina_asrama' =>
                            $validated['kesediaan_pembina_asrama'] ?? null,

                        // Pernyataan Kandidat
                        'pernyataan_kandidat' => true,

                        // Foto Diri
                        'foto_file_name' => $fotoFileName,

                        'foto_file_base64' => base64_encode(
                            $fotoDiri->get()
                        ),

                        // Berkas Lamaran
                        'file_name' => $berkasFileName,

                        'file_base64' => base64_encode(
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
                !($driveResult['success'] ?? false)
            ) {
                Log::error(
                    'Google Apps Script gagal memproses lamaran.',
                    [
                        'application_code' => $applicationCode,
                        'response' => $driveResult,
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
                    $driveResult['foto_file_id'] ?? null,

                'foto_file_url' =>
                    $driveResult['foto_file_url'] ?? null,

                // Berkas PDF
                'drive_file_id' =>
                    $driveResult['file_id'] ?? null,

                'drive_file_url' =>
                    $driveResult['file_url'] ?? null,
            ]);

        } catch (\Throwable $e) {
            Log::error(
                'Gagal mengirim data ke Google Apps Script.',
                [
                    'application_code' => $applicationCode,
                    'error' => $e->getMessage(),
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