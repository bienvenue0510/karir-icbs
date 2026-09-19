<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function index()
    {
        $applications = Application::latest()
            ->paginate(10);

        return view(
            'admin.applications.index',
            compact('applications')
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