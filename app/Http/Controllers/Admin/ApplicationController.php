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
        $query = Application::query()
            ->latest();

        /* Filter Lowongan / Periode Rekrutmen */
        if ($request->filled('job_posting_id')) {
            $query->where(
                'job_posting_id',
                $request->job_posting_id
            );
        }

        /* Filter Formasi */
        if ($request->filled('formasi')) {
            $query->where(
                'formasi',
                $request->formasi
            );
        }

        /* Filter Bidang Studi */
        if ($request->filled('bidang_studi')) {
            $query->where(
                'bidang_studi',
                $request->bidang_studi
            );
        }

        /* Filter Bagian */
        if ($request->filled('bagian')) {
            $query->where(
                'bagian',
                $request->bagian
            );
        }

        /* Filter Pendidikan */
        if ($request->filled('pendidikan_terakhir')) {
            $query->where(
                'pendidikan_terakhir',
                $request->pendidikan_terakhir
            );
        }

        /* Filter Kota / Kabupaten */
        if ($request->filled('kota_kabupaten_asal')) {
            $query->where(
                'kota_kabupaten_asal',
                $request->kota_kabupaten_asal
            );
        }

        /* Filter Nama / Institusi */
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($query) use ($search) {

                $query
                    ->where(
                        'name',
                        'like',
                        '%' . $search . '%'
                    )
                    ->orWhere(
                        'nama_institusi_pendidikan',
                        'like',
                        '%' . $search . '%'
                    );

            });
        }

        $applications = $query
            ->paginate(10)
            ->withQueryString();

        $jobPostings = JobPosting::query()
            ->latest('opened_at')
            ->latest('id')
            ->get();

        $formasiOptions = Application::query()
            ->whereNotNull('formasi')
            ->where('formasi', '!=', '')
            ->distinct()
            ->orderBy('formasi')
            ->pluck('formasi');

        $bidangStudiOptions = Application::query()
            ->whereNotNull('bidang_studi')
            ->where('bidang_studi', '!=', '')
            ->distinct()
            ->orderBy('bidang_studi')
            ->pluck('bidang_studi');

        $bagianOptions = Application::query()
            ->whereNotNull('bagian')
            ->where('bagian', '!=', '')
            ->distinct()
            ->orderBy('bagian')
            ->pluck('bagian');

        $pendidikanOptions = Application::query()
            ->whereNotNull('pendidikan_terakhir')
            ->where('pendidikan_terakhir', '!=', '')
            ->distinct()
            ->orderBy('pendidikan_terakhir')
            ->pluck('pendidikan_terakhir');

        $kotaOptions = Application::query()
            ->whereNotNull('kota_kabupaten_asal')
            ->where('kota_kabupaten_asal', '!=', '')
            ->distinct()
            ->orderBy('kota_kabupaten_asal')
            ->pluck('kota_kabupaten_asal');

        $selectedJobPosting = null;

        if ($request->filled('job_posting_id')) {

            $selectedJobPosting = JobPosting::find(
                $request->job_posting_id
            );
        }

        return view(
            'admin.applications.index',
            compact(
                'applications',
                'jobPostings',
                'formasiOptions',
                'bidangStudiOptions',
                'bagianOptions',
                'pendidikanOptions',
                'kotaOptions',
                'selectedJobPosting'
            )
        );
    }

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