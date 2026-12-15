<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AssessmentController extends Controller
{
    /**
     * Menampilkan formulir asesmen.
     */
    public function create()
    {
        $employees = Employee::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'gender',
                'job_group',
                'assigned_complex',
                'nipic',
            ]);

        return view('assessments.first', compact('employees'));
    }

    /**
     * Memproses dan menyimpan formulir asesmen.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([

            // IDENTITAS PEGAWAI
            'employee_id' => [
                'required',
                'integer',
                Rule::exists('employees', 'id')
                    ->where('is_active', true),
            ],

            // PERTANYAAN 1
            'will_continue_working' => [
                'required',
                'in:YA,TIDAK',
            ],

            'reason_not_continuing' => [
                'nullable',
                'required_if:will_continue_working,TIDAK',
                'string',
                'max:5000',
            ],

            // PERTANYAAN 2
            'will_continue_study' => [
                'required',
                'in:YA,TIDAK',
            ],

            'study_details' => [
                'nullable',
                'required_if:will_continue_study,YA',
                'string',
                'max:5000',
            ],

            // PERTANYAAN 3
            'will_apply_elsewhere' => [
                'required',
                'in:YA,TIDAK',
            ],

            'application_details' => [
                'nullable',
                'required_if:will_apply_elsewhere,YA',
                'string',
                'max:5000',
            ],

            // PERNYATAAN
            'data_confirmed' => [
                'required',
                'accepted',
            ],

            'data_declaration_agreed' => [
                'required',
                'accepted',
            ],
        ], [
            'employee_id.required' => 'Silakan pilih nama pegawai terlebih dahulu.',
            'employee_id.exists' => 'Data pegawai tidak ditemukan atau sudah tidak aktif.',

            'will_continue_working.required' => 'Silakan pilih status kelanjutan masa kerja.',
            'will_continue_study.required' => 'Silakan pilih status kelanjutan studi.',
            'will_apply_elsewhere.required' => 'Silakan pilih status rencana mengikuti seleksi atau lowongan kerja.',

            'reason_not_continuing.required_if' => 'Alasan tidak melanjutkan masa kerja wajib diisi.',
            'study_details.required_if' => 'Informasi pendidikan wajib diisi.',
            'application_details.required_if' => 'Informasi instansi dan formasi wajib diisi.',

            'data_confirmed.accepted' => 'Silakan konfirmasi bahwa jawaban telah diperiksa.',
            'data_declaration_agreed.accepted' => 'Silakan menyetujui pernyataan data.',
        ]);

        DB::transaction(function () use ($validated) {

            // Ambil pegawai yang masih aktif dari database.
            $employee = Employee::query()
                ->where('is_active', true)
                ->findOrFail($validated['employee_id']);

            // Simpan asesmen beserta snapshot identitas pegawai.
            EmployeeAssessment::create([

                'employee_id' => $employee->id,

                // SNAPSHOT IDENTITAS
                'employee_name' => $employee->name,
                'gender' => $employee->gender,
                'job_group' => $employee->job_group,
                'assigned_complex' => $employee->assigned_complex,
                'nipic' => $employee->nipic,

                // JAWABAN ASESMEN
                'will_continue_working' => $validated['will_continue_working'],

                'reason_not_continuing' =>
                    $validated['reason_not_continuing'] ?? null,

                'will_continue_study' => $validated['will_continue_study'],

                'study_details' =>
                    $validated['study_details'] ?? null,

                'will_apply_elsewhere' => $validated['will_apply_elsewhere'],

                'application_details' =>
                    $validated['application_details'] ?? null,

                // PERNYATAAN
                'data_confirmed' => true,
                'data_declaration_agreed' => true,
            ]);
        });

        return redirect()
            ->route('assessments.first.create')
            ->with(
                'success',
                'Formulir asesmen berhasil dikirim. Terima kasih.'
            );
    }
}
