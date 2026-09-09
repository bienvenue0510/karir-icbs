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
            'facebook' => ['required', 'string', 'max:255'],
            'instagram' => ['required', 'string', 'max:255'],
            'tiktok' => ['required', 'string', 'max:255'],

            // Informasi Tambahan
            'riwayat_penyakit' => ['nullable', 'string'],
            'riwayat_kecelakaan' => ['nullable', 'string'],
            'kepemilikan_kendaraan' => ['required', 'string', 'max:255'],

            // Pernyataan Kandidat
            'pernyataan_1' => ['accepted'],
            'pernyataan_2' => ['accepted'],
            'pernyataan_3' => ['accepted'],
            'pernyataan_4' => ['accepted'],
            'kesediaan_pembina_asrama' => ['nullable', 'string', 'max:255'],

            // Berkas
            'berkas_lamaran' => [
                'required',
                'file',
                'mimes:pdf',
                'max:10240',
            ],
        ]);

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
            ? ((int) substr($lastApplication->application_code, -4)) + 1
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

            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],

            'formasi' => $validated['formasi'],
            'bidang_studi' => $validated['bidang_studi'] ?? null,

            'jenis_kelamin' => $validated['jenis_kelamin'],
            'pendidikan_terakhir' => $validated['pendidikan_terakhir'],

            'aktivitas_pendidikan' =>
                $validated['aktivitas_pendidikan'] ?? null,

            'rekrutmen_instansi_lain' =>
                $validated['rekrutmen_instansi_lain'] ?? null,

            'merokok' => $validated['merokok'] ?? null,

            'komitmen_masa_tugas' =>
                $validated['komitmen_masa_tugas'] ?? null,

            'komitmen_tidak_mengikuti_seleksi_lain' =>
                $validated['komitmen_tidak_mengikuti_seleksi_lain'] ?? null,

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

            'bahasa_asing' =>
                $validated['bahasa_asing'] ?? null,

            'facebook' => $validated['facebook'],
            'instagram' => $validated['instagram'],
            'tiktok' => $validated['tiktok'],

            'riwayat_penyakit' =>
                $validated['riwayat_penyakit'] ?? null,

            'riwayat_kecelakaan' =>
                $validated['riwayat_kecelakaan'] ?? null,

            'kepemilikan_kendaraan' =>
                $validated['kepemilikan_kendaraan'] ?? null,

            'pernyataan_kandidat' => true,

            'kesediaan_pembina_asrama' =>
                $validated['kesediaan_pembina_asrama'] ?? null,
        ]);

        /*
         * Kirim seluruh data lamaran + PDF
         * ke Google Apps Script.
         */
        $file = $request->file('berkas_lamaran');

        $safeName = Str::slug($validated['name']);

        $fileName = $applicationCode . '_' . $safeName . '.pdf';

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
                        'bahasa_asing' =>
                            $validated['bahasa_asing'] ?? [],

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

                        // Berkas
                        'file_name' => $fileName,

                        'file_base64' => base64_encode(
                            $file->get()
                        ),
                    ]
                );

            $driveResult = $response->json();

            /*
             * Pastikan Apps Script benar-benar berhasil
             * sebelum menyimpan referensi Google Drive.
             */
            if (
                !$response->successful() ||
                !($driveResult['success'] ?? false)
            ) {
                Log::error(
                    'Google Apps Script gagal menerima PDF.',
                    [
                        'application_code' => $applicationCode,
                        'response' => $driveResult,
                    ]
                );

                return redirect()
                    ->route('applications.create')
                    ->with(
                        'error',
                        'Data lamaran berhasil disimpan, tetapi berkas PDF gagal dikirim ke Google Drive. Silakan hubungi admin.'
                    );
            }

            /*
             * Simpan referensi file Google Drive
             * ke MariaDB.
             */
            $application->update([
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
                    'Data lamaran berhasil disimpan, tetapi terjadi kendala saat mengirim berkas PDF. Silakan hubungi admin.'
                );
        }

        return redirect()
            ->route('applications.create')
            ->with(
                'success',
                'Lamaran berhasil dikirim dengan kode ' .
                $applicationCode .
                '.'
            );
    }
}