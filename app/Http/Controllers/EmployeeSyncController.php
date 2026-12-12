<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class EmployeeSyncController extends Controller
{
    private function authorized(Request $request): bool
    {
        $token = config('services.employee_sync.token');
        $authorization = $request->bearerToken();

        return $token
            && $authorization
            && hash_equals($token, $authorization);
    }

    private function normalize(?string $value): string
    {
        return mb_strtolower(
            trim(preg_replace('/\s+/', ' ', $value ?? ''))
        );
    }

    private function nullableValue(?string $value): ?string
    {
        $value = trim($value ?? '');

        return $value === '' ? null : $value;
    }

    private function prepareEmployees(array $items): array
    {
        return collect($items)->map(function ($item) {
            return [
                'name' => trim($item['name']),
                'gender' => $this->nullableValue($item['gender'] ?? null),
                'job_group' => $this->nullableValue($item['job_group'] ?? null),
                'assigned_complex' => $this->nullableValue($item['assigned_complex'] ?? null),
                'nipic' => $this->nullableValue($item['nipic'] ?? null),
            ];
        })->values()->all();
    }

    private function calculateSync(array $incoming): array
    {
        $employees = Employee::query()->lockForUpdate()->get();

        $matchedIds = [];
        $updates = [];
        $creates = [];

        foreach ($incoming as $item) {
            $normalizedName = $this->normalize($item['name']);

            $allSameName = $employees->filter(
                fn ($employee) =>
                    $this->normalize($employee->name) === $normalizedName
            );

            $candidates = $allSameName->filter(
                fn ($employee) =>
                    !in_array($employee->id, $matchedIds, true)
            );

            $match = null;

            if ($allSameName->count() <= 1) {
                $match = $candidates->first();
            } else {
                $exactMatches = $candidates->filter(
                    fn ($employee) =>
                        $this->normalize($employee->assigned_complex)
                            === $this->normalize($item['assigned_complex'])
                        && $this->normalize($employee->job_group)
                            === $this->normalize($item['job_group'])
                );

                if ($exactMatches->count() !== 1) {
                    throw ValidationException::withMessages([
                        'employee' => [
                            'Nama ganda tidak dapat dicocokkan dengan aman: '
                            . $item['name']
                            . '. Periksa komplek dan kelompok jabatan.'
                        ],
                    ]);
                }

                $match = $exactMatches->first();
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

        return [
            'updates' => $updates,
            'creates' => $creates,
            'deleted' => $deleted,
            'summary' => [
                'total' => count($incoming),
                'created' => count($creates),
                'updated' => count($updates),
                'to_be_deleted' => $deleted->count(),
            ],
        ];
    }

    /**
     * Menerima satu batch dan menyimpannya sebagai staging.
     */
    public function storeBatch(Request $request)
    {
        if (!$this->authorized($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'sync_id' => ['required', 'string', 'max:64'],
            'batch_index' => ['required', 'integer', 'min:0'],
            'total_batches' => ['required', 'integer', 'min:1', 'max:100'],
            'employees' => ['required', 'array', 'min:1', 'max:50'],
            'employees.*.name' => ['required', 'string', 'max:255'],
            'employees.*.gender' => ['nullable', 'string', 'max:100'],
            'employees.*.job_group' => ['nullable', 'string', 'max:255'],
            'employees.*.assigned_complex' => ['nullable', 'string', 'max:255'],
            'employees.*.nipic' => ['nullable', 'string', 'max:100'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi batch gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $index = (int) $request->batch_index;
        $total = (int) $request->total_batches;

        if ($index >= $total) {
            return response()->json([
                'success' => false,
                'message' => 'Indeks batch tidak valid.',
            ], 422);
        }

        $incoming = $this->prepareEmployees(
            $request->input('employees')
        );

        if (collect($incoming)->contains(
            fn ($item) => $item['name'] === ''
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Nama pegawai tidak boleh kosong.',
            ], 422);
        }

        $syncId = $request->sync_id;

        $existing = DB::table('employee_sync_batches')
            ->where('sync_id', $syncId)
            ->first();

        if ($existing && DB::table('employee_sync_batches')
            ->where('sync_id', $syncId)
            ->where('total_batches', '!=', $total)
            ->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Jumlah batch tidak konsisten.',
            ], 422);
        }

        if ($existing && $existing->applied_at) {
            return response()->json([
                'success' => false,
                'message' => 'Sinkronisasi ini sudah diterapkan.',
            ], 409);
        }

        DB::table('employee_sync_batches')->updateOrInsert(
            [
                'sync_id' => $syncId,
                'batch_index' => $index,
            ],
            [
                'total_batches' => $total,
                'employees' => json_encode($incoming),
                'updated_at' => now(),
                'created_at' => $existing?->created_at ?? now(),
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Batch berhasil disimpan.',
            'batch_index' => $index,
            'total_batches' => $total,
            'received' => count($incoming),
        ]);
    }

    /**
     * Menggabungkan seluruh batch, simulasi, atau menerapkan perubahan.
     */
    public function finalize(Request $request)
    {
        if (!$this->authorized($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'sync_id' => ['required', 'string', 'max:64'],
            'dry_run' => ['required', 'boolean'],
            'confirm_deletions' => ['sometimes', 'boolean'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi finalisasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $syncId = $request->sync_id;
        $dryRun = $request->boolean('dry_run');
        $confirmDeletions = $request->boolean('confirm_deletions');

        if (!$dryRun && !$confirmDeletions) {
            return response()->json([
                'success' => false,
                'message' => 'Konfirmasi penghapusan wajib diberikan.',
            ], 422);
        }

        return DB::transaction(function () use (
            $syncId,
            $dryRun,
            $confirmDeletions
        ) {
            $batches = DB::table('employee_sync_batches')
                ->where('sync_id', $syncId)
                ->orderBy('batch_index')
                ->lockForUpdate()
                ->get();

            if ($batches->isEmpty()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data staging tidak ditemukan.',
                ], 404);
            }

            if ($batches->first()->applied_at) {
                return response()->json(
                    json_decode($batches->first()->result, true)
                );
            }

            $totalBatches = (int) $batches->first()->total_batches;

            if (
                $batches->count() !== $totalBatches
                || $batches->pluck('batch_index')->unique()->count() !== $totalBatches
            ) {
                return response()->json([
                    'success' => false,
                    'message' => 'Belum semua batch diterima.',
                    'received_batches' => $batches->count(),
                    'expected_batches' => $totalBatches,
                ], 422);
            }

            foreach ($batches as $batch) {
                if ((int) $batch->total_batches !== $totalBatches) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Jumlah batch tidak konsisten.',
                    ], 422);
                }
            }

            $incoming = [];

            foreach ($batches as $batch) {
                $incoming = array_merge(
                    $incoming,
                    json_decode($batch->employees, true) ?? []
                );
            }

            if (empty($incoming)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Data pegawai kosong.',
                ], 422);
            }

            // Cegah identitas ganda pada seluruh batch.
            $identityKeys = [];

            foreach ($incoming as $item) {
                $key = implode('|', [
                    $this->normalize($item['name']),
                    $this->normalize($item['assigned_complex']),
                    $this->normalize($item['job_group']),
                ]);

                if (isset($identityKeys[$key])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Duplikasi identitas ditemukan: '
                            . $item['name'],
                    ], 422);
                }

                $identityKeys[$key] = true;
            }

            $plan = $this->calculateSync($incoming);
            $summary = $plan['summary'];

            if ($dryRun) {
                return response()->json([
                    'success' => true,
                    'dry_run' => true,
                    'message' => 'Simulasi sinkronisasi berhasil.',
                    'summary' => $summary,
                    'deleted_employees' => $plan['deleted']
                        ->map(fn ($employee) => [
                            'name' => $employee->name,
                            'assigned_complex' => $employee->assigned_complex,
                            'job_group' => $employee->job_group,
                        ])->values(),
                ]);
            }

            foreach ($plan['updates'] as $update) {
                Employee::whereKey($update['id'])
                    ->update($update['data']);
            }

            foreach ($plan['creates'] as $data) {
                Employee::create($data);
            }

            // Penghapusan global hanya setelah semua batch lengkap.
            if ($confirmDeletions) {
                Employee::whereIn(
                    'id',
                    $plan['deleted']->pluck('id')
                )->delete();
            }

            $result = [
                'success' => true,
                'dry_run' => false,
                'message' => 'Sinkronisasi berhasil.',
                'summary' => [
                    'total' => $summary['total'],
                    'created' => $summary['created'],
                    'updated' => $summary['updated'],
                    'deleted' => $confirmDeletions
                        ? $summary['to_be_deleted']
                        : 0,
                ],
            ];

            DB::table('employee_sync_batches')
                ->where('sync_id', $syncId)
                ->update([
                    'applied_at' => now(),
                    'result' => json_encode($result),
                    'updated_at' => now(),
                ]);

            return response()->json($result);
        });
    }

    /**
     * Membatalkan staging simulasi yang belum diterapkan.
     */
    public function cancel(Request $request)
    {
        if (!$this->authorized($request)) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 401);
        }

        $validator = Validator::make($request->all(), [
            'sync_id' => ['required', 'string', 'max:64'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Sync ID tidak valid.',
            ], 422);
        }

        DB::table('employee_sync_batches')
            ->where('sync_id', $request->sync_id)
            ->whereNull('applied_at')
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Staging dibatalkan.',
        ]);
    }

    /**
     * Endpoint sinkronisasi lama tetap tersedia.
     */
    public function sync(Request $request)
    {
        if (!$this->authorized($request)) {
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

        $incoming = $this->prepareEmployees(
            $request->input('employees')
        );

        if (collect($incoming)->contains(
            fn ($item) => $item['name'] === ''
        )) {
            return response()->json([
                'success' => false,
                'message' => 'Terdapat nama kosong.',
            ], 422);
        }

        $dryRun = $request->boolean('dry_run', true);
        $confirmDeletions = $request->boolean('confirm_deletions');

        if (!$dryRun && !$confirmDeletions) {
            return response()->json([
                'success' => false,
                'message' => 'Konfirmasi penghapusan wajib diberikan.',
            ], 422);
        }

        return DB::transaction(function () use (
            $incoming,
            $dryRun,
            $confirmDeletions
        ) {
            $plan = $this->calculateSync($incoming);

            if ($dryRun) {
                return response()->json([
                    'success' => true,
                    'dry_run' => true,
                    'message' => 'Simulasi sinkronisasi berhasil.',
                    'summary' => $plan['summary'],
                    'deleted_employees' => $plan['deleted']->map(
                        fn ($employee) => [
                            'name' => $employee->name,
                            'assigned_complex' => $employee->assigned_complex,
                            'job_group' => $employee->job_group,
                        ]
                    )->values(),
                ]);
            }

            foreach ($plan['updates'] as $update) {
                Employee::whereKey($update['id'])
                    ->update($update['data']);
            }

            foreach ($plan['creates'] as $data) {
                Employee::create($data);
            }

            if ($confirmDeletions) {
                Employee::whereIn(
                    'id',
                    $plan['deleted']->pluck('id')
                )->delete();
            }

            return response()->json([
                'success' => true,
                'dry_run' => false,
                'message' => 'Sinkronisasi berhasil.',
                'summary' => [
                    'total' => $plan['summary']['total'],
                    'created' => $plan['summary']['created'],
                    'updated' => $plan['summary']['updated'],
                    'deleted' => $confirmDeletions
                        ? $plan['summary']['to_be_deleted']
                        : 0,
                ],
            ]);
        });
    }
}