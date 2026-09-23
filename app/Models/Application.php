<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    protected $fillable = [
        'application_code',
        'job_posting_id',

        // Data Diri
        'name',
        'tempat_lahir',
        'tanggal_lahir',
        'email',
        'phone',
        'jenis_kelamin',
        'status_perkawinan',
        'alamat_ktp',
        'kota_kabupaten_asal',
        'alamat_saat_ini',

        // Data Lamaran
        'formasi',
        'bidang_studi',
        'bagian',

        // Pendidikan
        'pendidikan_terakhir',
        'nama_institusi_pendidikan',
        'program_studi_pendidikan',
        'ipk',
        'tahun_penerbitan_ijazah',
        'aktivitas_pendidikan',

        // Kualifikasi & Rekrutmen
        'rekrutmen_instansi_lain',
        'merokok',

        // Komitmen
        'komitmen_masa_tugas',
        'komitmen_tidak_mengikuti_seleksi_lain',

        // Pengalaman & Prestasi
        'kursus_pelatihan',
        'pengalaman_kerja',
        'pengalaman_organisasi',
        'prestasi',
        'alasan_bergabung',

        // Bahasa & Media Sosial
        'bahasa_asing',
        'facebook',
        'instagram',
        'tiktok',

        // Informasi Tambahan
        'riwayat_penyakit',
        'riwayat_kecelakaan',
        'kepemilikan_kendaraan',

        // Pernyataan
        'pernyataan_kandidat',
        'kesediaan_pembina_asrama',

        // Pas Foto
        'foto_file_id',
        'foto_file_url',
        'foto_path',

        // Berkas Lamaran
        'drive_file_id',
        'drive_file_url',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'ipk' => 'decimal:2',
            'bahasa_asing' => 'array',
            'merokok' => 'boolean',
            'pernyataan_kandidat' => 'boolean',
        ];
    }

    public function jobPosting()
    {
        return $this->belongsTo(JobPosting::class);
    }
}