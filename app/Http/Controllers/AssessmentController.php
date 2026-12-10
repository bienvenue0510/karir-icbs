<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => [
                'required',
                'integer',
                'exists:employees,id',
            ],

            'will_continue_working' => [
                'required',
                'in:YA,TIDAK',
            ],

            'reason_not_continuing' => [
                'required_if:will_continue_working,TIDAK',
                'string',
                'max:5000',
            ],

            'will_continue_study' => [
                'required',
                'in:YA,TIDAK',
            ],

            'study_details' => [
                'required_if:will_continue_study,YA',
                'string',
                'max:5000',
            ],

            'will_apply_elsewhere' => [
                'required',
                'in:YA,TIDAK',
            ],

            'application_details' => [
                'required_if:will_apply_elsewhere,YA',
                'string',
                'max:5000',
            ],

            'data_confirmed' => [
                'required',
                'accepted',
            ],

            'data_declaration_agreed' => [
                'required',
                'accepted',
            ],
        ]);

        DB::transaction(function () use ($validated) {

            // Ambil identitas dari database, bukan dari input browser.
            $employee = Employee::findOrFail($validated['employee_id']);

            EmployeeAssessment::create([
                'employee_id' => $employee->id,

                // Snapshot identitas pegawai
                'employee_name' => $employee->name,
                'gender' => $employee->gender,
                'job_group' => $employee->job_group,
                'assigned_complex' => $employee->assigned_complex,
                'nipic' => $employee->nipic,

                // Jawaban asesmen
                'will_continue_working' => $validated['will_continue_working'],
                'reason_not_continuing' => $validated['reason_not_continuing'] ?? null,

                'will_continue_study' => $validated['will_continue_study'],
                'study_details' => $validated['study_details'] ?? null,

                'will_apply_elsewhere' => $validated['will_apply_elsewhere'],
                'application_details' => $validated['application_details'] ?? null,

                // Pernyataan
                'data_confirmed' => true,
                'data_declaration_agreed' => true,
            ]);
        });

        return redirect()
            ->route('assessments.first.create')
            ->with('success', 'Formulir asesmen berhasil dikirim. Terima kasih.');
    }
}
