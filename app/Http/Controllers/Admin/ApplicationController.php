<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use App\Models\JobPosting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Validasi Filter
        |--------------------------------------------------------------------------
        */

        $request->validate([
            'tanggal_mulai' => [
                'nullable',
                'date_format:Y-m-d',
            ],
            'tanggal_akhir' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:tanggal_mulai',
            ],
            'periode' => [
                'nullable',
                'in:30_hari,3_bulan,6_bulan,1_tahun,custom',
            ],
            'job_posting_id' => [
                'nullable',
                'integer',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Filter Periode Pendaftaran
        |--------------------------------------------------------------------------
        */

        $startDate = null;
        $endDate = null;

        if (
            $request->filled('tanggal_mulai') ||
            $request->filled('tanggal_akhir')
        ) {
            $startDate = $request->tanggal_mulai;
            $endDate = $request->tanggal_akhir;
        } else {
            $startDate = match ($request->periode) {
                '30_hari' => now()->subDays(30)->startOfDay(),
                '3_bulan' => now()->subMonthsNoOverflow(3)->startOfDay(),
                '6_bulan' => now()->subMonthsNoOverflow(6)->startOfDay(),
                '1_tahun' => now()->subYear()->startOfDay(),
                default => null,
            };

            $endDate = now()->endOfDay();
        }

        /*
        |--------------------------------------------------------------------------
        | Query Dasar
        |--------------------------------------------------------------------------
        */

        $baseQuery = Application::query();

        if ($startDate) {
            $baseQuery->whereDate(
                'created_at',
                '>=',
                $startDate
            );
        }

        if ($endDate) {
            $baseQuery->whereDate(
                'created_at',
                '<=',
                $endDate
            );
        }

        if ($request->filled('search')) {
            $search = trim($request->search);

            $baseQuery->where(function ($query) use ($search) {
                $query
                    ->where('name', 'like', '%' . $search . '%')
                    ->orWhere(
                        'nama_institusi_pendidikan',
                        'like',
                        '%' . $search . '%'
                    );
            });
        }

        /*
        |--------------------------------------------------------------------------
        | Filter Berjenjang
        |--------------------------------------------------------------------------
        |
        | Setiap opsi diambil dari hasil filter sebelumnya.
        | Dengan demikian, pilihan yang tidak memiliki kandidat
        | pada kombinasi filter aktif tidak ditampilkan.
        |
        */

        $filterDefinitions = [
            'job_posting_id' => 'job_posting_id',
            'formasi' => 'formasi',
            'bidang_studi' => 'bidang_studi',
            'bagian' => 'bagian',
            'pendidikan_terakhir' => 'pendidikan_terakhir',
            'kota_kabupaten_asal' => 'kota_kabupaten_asal',
            'jenis_kelamin' => 'jenis_kelamin',
            'status_perkawinan' => 'status_perkawinan',
            'aktivitas_pendidikan' => 'aktivitas_pendidikan',
            'rekrutmen_instansi_lain' => 'rekrutmen_instansi_lain',
            'kesediaan_pembina_asrama' => 'kesediaan_pembina_asrama',
            'kepemilikan_kendaraan' => 'kepemilikan_kendaraan',
        ];

        $filterOptions = [];
        $progressiveQuery = clone $baseQuery;

        foreach ($filterDefinitions as $requestKey => $column) {
            $optionQuery = clone $progressiveQuery;

            $filterOptions[$requestKey] = $optionQuery
                ->whereNotNull($column)
                ->where($column, '!=', '')
                ->distinct()
                ->orderBy($column)
                ->pluck($column);

            if ($request->filled($requestKey)) {
                $progressiveQuery->where(
                    $column,
                    $request->input($requestKey)
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Query Utama Data Pendaftar
        |--------------------------------------------------------------------------
        */

        $query = clone $baseQuery;

        foreach ($filterDefinitions as $requestKey => $column) {
            if ($request->filled($requestKey)) {
                $query->where(
                    $column,
                    $request->input($requestKey)
                );
            }
        }

        $applications = $query
            ->latest('created_at')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | Daftar Lowongan yang Memiliki Kandidat
        |--------------------------------------------------------------------------
        */

        $jobPostingIds = $filterOptions['job_posting_id'];

        $jobPostings = JobPosting::query()
            ->whereIn('id', $jobPostingIds)
            ->orderByDesc('opened_at')
            ->orderByDesc('id')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Label Filter
        |--------------------------------------------------------------------------
        */

        $filterLabels = [
            'formasi' => 'Formasi',
            'bidang_studi' => 'Bidang Studi',
            'bagian' => 'Bagian',
            'pendidikan_terakhir' => 'Pendidikan Terakhir',
            'kota_kabupaten_asal' => 'Kota / Kabupaten Asal',
            'jenis_kelamin' => 'Jenis Kelamin',
            'status_perkawinan' => 'Status Perkawinan',
            'aktivitas_pendidikan' => 'Aktivitas Pendidikan',
            'rekrutmen_instansi_lain' => 'Rekrutmen di Instansi Lain',
            'kesediaan_pembina_asrama' => 'Kesediaan Menjadi Pembina Asrama',
            'kepemilikan_kendaraan' => 'Kepemilikan Kendaraan',
        ];

        /*
        |--------------------------------------------------------------------------
        | Lowongan Terpilih
        |--------------------------------------------------------------------------
        */

        $selectedJobPosting = null;

        if ($request->filled('job_posting_id')) {
            $selectedJobPosting = JobPosting::find(
                $request->job_posting_id
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Kirim Data ke View
        |--------------------------------------------------------------------------
        */

        return view(
            'admin.applications.index',
            compact(
                'applications',
                'jobPostings',
                'filterOptions',
                'filterLabels',
                'selectedJobPosting'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Hapus Data Kandidat
    |--------------------------------------------------------------------------
    */

    public function destroy(Application $application): RedirectResponse
    {
        $fotoPath = $application->foto_path;

        DB::transaction(function () use ($application) {
            $admin = auth()->user();

            AuditLog::create([
                'user_id' => $admin?->id,

                'admin_name' => $admin?->name
                    ?? $admin?->email
                    ?? 'Admin',

                'action' => 'delete',

                'target_type' => 'Application',
                'target_id' => (string) $application->id,
                'target_name' => $application->name,

                'description' =>
                    'Menghapus data kandidat ' .
                    $application->name .
                    ' (' .
                    $application->application_code .
                    ') dari sistem admin.',
            ]);

            $application->delete();
        });

        /*
        |--------------------------------------------------------------------------
        | Hapus Foto Lokal
        |--------------------------------------------------------------------------
        |
        | File di Google Drive tidak dihapus.
        |
        */

        if ($fotoPath) {
            Storage::disk('public')->delete($fotoPath);
        }

        return redirect()
            ->route('admin.applications.index')
            ->with(
                'success',
                'Data kandidat berhasil dihapus.'
            );
    }
}