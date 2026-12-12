<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class EmployeeSyncController extends Controller
{
    public function sync(Request $request)
    {
        // Autentikasi Bearer Token
        $token = config('services.employee_sync.token');
        $authorization = $request->bearerToken();

        if (!$token || !$authorization || !hash_equals($token, $authorization)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'employees' => ['required', 'array', 'min:1'],
            'employees.*.name' => ['required', 'string', 'max:255'],
            'employees.*.gender' => ['nullable', 'string', 'max:100'],
            'employees.*.job_group' => ['nullable', 'string', 'max:255'],
            'employees.*.assigned_complex' => ['nullable', 'string', 'max:255'],
            'employees.*.nipic' => ['nullable', 'string', 'max:100'],
            'dry_run' => ['sometimes', 'boolean'],
            'confirm_deletions' => ['sometimes', 'boolean'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi data gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $dryRun = $request->boolean('dry_run', true);
        $confirmDeletions = $request->boolean('confirm_deletions', false);

        $incoming = collect($request->input('employees'))
            ->map(function ($item) {
                return [
                    'name' => trim($item['name']),
                    'gender' => $this->nullableValue($item['gender'] ?? null),
                    'job_group' => $this->nullableValue($item['job_group'] ?? null),
                    'assigned_complex' => $this->nullableValue($item['assigned_complex'] ?? null),
                    'nipic' => $this->nullableValue($item['nipic'] ?? null),
                ];
            });

        // Pastikan tidak ada nama kosong setelah trim.
        if ($incoming->contains(fn ($item) => $item['name'] === '')) {
            return response()->json([
                'success' => false,
                'message' => 'Terdapat baris dengan nama kosong.',
            ], 422);
        }

        $employees = Employee::all();

        $matchedIds = [];
        $updates = [];
        $creates = [];

        foreach ($incoming as $item) {

            $normalizedName = $this->normalize($item['name']);

            $allSameName = $employees->filter(function ($employee) use ($normalizedName) {
                return $this->normalize($employee->name) === $normalizedName;
            });

            $candidates = $allSameName->filter(function ($employee) use ($matchedIds) {
                return !in_array($employee->id, $matchedIds, true);
            });

            $match = null;

            if ($allSameName->count() <= 1) {
                // Nama hanya satu: cocokkan berdasarkan nama.
                $match = $candidates->first();
            } else {
                // Nama ganda: wajib cocokkan kompleks dan kelompok jabatan.
                $exactMatches = $candidates->filter(function ($employee) use ($item) {
                    return $this->normalize($employee->assigned_complex)
                            === $this->normalize($item['assigned_complex'])
                        && $this->normalize($employee->job_group)
                            === $this->normalize($item['job_group']);
                });

                if ($exactMatches->count() === 1) {
                    $match = $exactMatches->first();
                } else {
                    return response()->json([
                        'success' => false,
                        'message' => 'Sinkronisasi dihentikan karena nama ganda tidak dapat dicocokkan dengan aman.',
                        'employee' => $item['name'],
                        'complex' => $item['assigned_complex'],
                        'job_group' => $item['job_group'],
                    ], 422);
                }
            }

            if ($match) {
                $matchedIds[] = $match->id;
                $updates[] = [
                    'id' => $match->id,
                    'data' => $item,
                ];
            } else {
                $creates[] = $item;
            }
        }

        $deleted = $employees
            ->whereNotIn('id', $matchedIds)
            ->values();

        $summary = [
            'total' => $incoming->count(),
            'created' => count($creates),
            'updated' => count($updates),
            'to_be_deleted' => $deleted->count(),
        ];

        // Simulasi: tidak mengubah database.
        if ($dryRun) {
            return response()->json([
                'success' => true,
                'dry_run' => true,
                'message' => 'Simulasi sinkronisasi berhasil.',
                'summary' => $summary,
                'deleted_employees' => $deleted->map(fn ($employee) => [
                    'name' => $employee->name,
                    'assigned_complex' => $employee->assigned_complex,
                    'job_group' => $employee->job_group,
                ])->values(),
            ]);
        }

        DB::transaction(function () use (
            $updates,
            $creates,
            $deleted,
            $confirmDeletions
        ) {
            foreach ($updates as $update) {
                Employee::whereKey($update['id'])->update($update['data']);
            }

            foreach ($creates as $data) {
                Employee::create($data);
            }

            if ($confirmDeletions) {
                Employee::whereIn('id', $deleted->pluck('id'))->delete();
            }
        });

        return response()->json([
            'success' => true,
            'dry_run' => false,
            'message' => 'Sinkronisasi berhasil.',
            'summary' => [
                'total' => count($updates) + count($creates),
                'created' => count($creates),
                'updated' => count($updates),
                'deleted' => $confirmDeletions ? $deleted->count() : 0,
            ],
        ]);
    }

    private function normalize(?string $value): string
    {
        return mb_strtolower(trim(preg_replace('/\s+/', ' ', $value ?? '')));
    }

    private function nullableValue(?string $value): ?string
    {
        $value = trim($value ?? '');

        return $value === '' ? null : $value;
    }
}