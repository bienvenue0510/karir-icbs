<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeSyncController extends Controller
{
    public function sync(Request $request)
    {
        // Autentikasi Bearer Token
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

        // Validasi data dari Spreadsheet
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
        ]);

        $created = 0;
        $updated = 0;
        $deleted = 0;

        DB::transaction(function () use (
            $validated,
            &$created,
            &$updated,
            &$deleted
        ) {
            $activeNipics = collect($validated['employees'])
                ->map(fn ($data) => trim($data['nipic']))
                ->all();

            // Buat pegawai baru atau perbarui data yang sudah ada
            foreach ($validated['employees'] as $data) {
                $employee = Employee::updateOrCreate(
                    [
                        'nipic' => trim($data['nipic']),
                    ],
                    [
                        'name' => trim($data['name']),
                        'gender' => $data['gender'] ?? null,
                        'job_group' => $data['job_group'] ?? null,
                        'assigned_complex' => $data['assigned_complex'] ?? null,
                    ]
                );

                if ($employee->wasRecentlyCreated) {
                    $created++;
                } else {
                    $updated++;
                }
            }

            // Hapus pegawai yang sudah tidak ada di Spreadsheet
            $deleted = Employee::query()
                ->whereNotIn('nipic', $activeNipics)
                ->delete();
        });

        return response()->json([
            'success' => true,
            'message' => 'Sinkronisasi karyawan berhasil.',
            'summary' => [
                'total' => count($validated['employees']),
                'created' => $created,
                'updated' => $updated,
                'deleted' => $deleted,
            ],
        ]);
    }
}