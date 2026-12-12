<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeSyncController extends Controller
{
    public function sync(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | 1. Autentikasi Bearer Token
        |--------------------------------------------------------------------------
        */

        $expectedToken = (string) config('services.employee_sync.token');
        $providedToken = (string) $request->bearerToken();

        if ($expectedToken === '') {
            return response()->json([
                'success' => false,
                'message' => 'Token sinkronisasi belum dikonfigurasi.',
            ], 503);
        }

        if (
            $providedToken === '' ||
            ! hash_equals($expectedToken, $providedToken)
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 401);
        }

        /*
        |--------------------------------------------------------------------------
        | 2. Validasi Payload
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([
            'employees' => [
                'required',
                'array',
                'min:1',
            ],

            'employees.*.name' => [
                'required',
                'string',
                'max:255',
            ],

            'employees.*.gender' => [
                'nullable',
                'string',
                'max:255',
            ],

            'employees.*.job_group' => [
                'nullable',
                'string',
                'max:255',
            ],

            'employees.*.assigned_complex' => [
                'nullable',
                'string',
                'max:255',
            ],

            'employees.*.nipic' => [
                'required',
                'string',
                'max:255',
                'distinct:ignore_case',
            ],

            'dry_run' => [
                'sometimes',
                'boolean',
            ],

            'confirm_deletions' => [
                'sometimes',
                'boolean',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | 3. Normalisasi NIPic
        |--------------------------------------------------------------------------
        */

        $employees = collect($validated['employees'])
            ->map(function ($data) {
                return [
                    'name' => trim($data['name']),
                    'gender' => isset($data['gender'])
                        ? trim($data['gender']) ?: null
                        : null,
                    'job_group' => isset($data['job_group'])
                        ? trim($data['job_group']) ?: null
                        : null,
                    'assigned_complex' => isset($data['assigned_complex'])
                        ? trim($data['assigned_complex']) ?: null
                        : null,
                    'nipic' => trim($data['nipic']),
                ];
            });

        if ($employees->contains(fn ($data) => $data['nipic'] === '')) {
            return response()->json([
                'success' => false,
                'message' => 'NIPic tidak boleh kosong.',
            ], 422);
        }

        $activeNipics = $employees
            ->pluck('nipic')
            ->map(fn ($nipic) => strtoupper($nipic))
            ->unique()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | 4. Hitung Perubahan
        |--------------------------------------------------------------------------
        */

        $existingNipics = Employee::query()
            ->pluck('nipic')
            ->map(fn ($nipic) => strtoupper(trim($nipic)));

        $created = $activeNipics
            ->diff($existingNipics)
            ->count();

        $updated = $activeNipics
            ->intersect($existingNipics)
            ->count();

        $deleted = $existingNipics
            ->diff($activeNipics)
            ->count();

        $dryRun = $request->boolean('dry_run', true);
        $confirmDeletions = $request->boolean('confirm_deletions', false);

        /*
        |--------------------------------------------------------------------------
        | 5. Mode Simulasi
        |--------------------------------------------------------------------------
        */

        if ($dryRun) {
            return response()->json([
                'success' => true,
                'dry_run' => true,
                'message' => 'Simulasi berhasil. Database tidak diubah.',
                'summary' => [
                    'total' => $employees->count(),
                    'created' => $created,
                    'updated' => $updated,
                    'deleted' => $deleted,
                ],
            ]);
        }

        /*
        |--------------------------------------------------------------------------
        | 6. Sinkronisasi Aktual
        |--------------------------------------------------------------------------
        */

        DB::transaction(function () use (
            $employees,
            $activeNipics,
            $confirmDeletions
        ) {
            foreach ($employees as $data) {
                Employee::updateOrCreate(
                    [
                        'nipic' => $data['nipic'],
                    ],
                    [
                        'name' => $data['name'],
                        'gender' => $data['gender'],
                        'job_group' => $data['job_group'],
                        'assigned_complex' => $data['assigned_complex'],
                    ]
                );
            }

            // Penghapusan hanya dilakukan jika dikonfirmasi secara eksplisit.
            if ($confirmDeletions) {
                Employee::query()
                    ->whereNotIn('nipic', $employees->pluck('nipic'))
                    ->delete();
            }
        });

        return response()->json([
            'success' => true,
            'dry_run' => false,
            'message' => 'Sinkronisasi karyawan berhasil.',
            'summary' => [
                'total' => $employees->count(),
                'created' => $created,
                'updated' => $updated,
                'deleted' => $confirmDeletions ? $deleted : 0,
                'deletion_confirmed' => $confirmDeletions,
            ],
        ]);
    }
}