<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\EmployeeAssessment;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class EmployeeAssessmentController extends Controller
{
    /**
     * Query utama untuk filter asesmen.
     * Digunakan bersama oleh halaman daftar dan export Excel.
     */
    private function filteredAssessments(Request $request)
    {
        $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'complex' => ['nullable', 'string', 'max:255'],
            'assessment_type' => ['nullable', 'in:employee'],
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        return EmployeeAssessment::query()
            ->when($request->filled('search'), function ($query) use ($request) {
                $search = $request->search;

                $query->where(function ($q) use ($search) {
                    $q->where('employee_name', 'like', "%{$search}%")
                        ->orWhere('nipic', 'like', "%{$search}%");
                });
            })
            ->when($request->filled('complex'), function ($query) use ($request) {
                $query->where('assigned_complex', $request->complex);
            })
            ->when($request->filled('date_from'), function ($query) use ($request) {
                $query->whereDate('created_at', '>=', $request->date_from);
            })
            ->when($request->filled('date_to'), function ($query) use ($request) {
                $query->whereDate('created_at', '<=', $request->date_to);
            })
            ->latest();
    }

    /*Method Destroy */
    public function destroy(EmployeeAssessment $employeeAssessment)
    {
        $employeeName = $employeeAssessment->employee_name;

        $employeeAssessment->delete();

        return redirect()
            ->route('admin.employee-assessments.index')
            ->with('success', "Hasil asesmen atas nama {$employeeName} berhasil dihapus.");
    }

    /**
     * Halaman daftar asesmen.
     */
    public function index(Request $request)
    {
        $totalEmployees = Employee::where('is_active', true)->count();

        $totalSubmitted = EmployeeAssessment::query()
            ->whereNotNull('employee_id')
            ->distinct('employee_id')
            ->count('employee_id');

        $totalNotSubmitted = max(0, $totalEmployees - $totalSubmitted);

        $participation = $totalEmployees > 0
            ? round(($totalSubmitted / $totalEmployees) * 100, 1)
            : 0;

        $complexes = Employee::query()
            ->where('is_active', true)
            ->whereNotNull('assigned_complex')
            ->distinct()
            ->orderBy('assigned_complex')
            ->pluck('assigned_complex');

        $assessments = $this->filteredAssessments($request)
            ->paginate(15)
            ->withQueryString();

        return view('admin.employee-assessments.index', compact(
            'totalEmployees',
            'totalSubmitted',
            'totalNotSubmitted',
            'participation',
            'complexes',
            'assessments'
        ));
    }


    /**
     * Detail asesmen pegawai.
     */
    public function show(EmployeeAssessment $employeeAssessment)
    {
        return view('admin.employee-assessments.show', compact(
            'employeeAssessment'
        ));
    }


    /**
     * Export hasil asesmen ke Excel.
     */
    public function export(Request $request)
    {
        $assessments = $this->filteredAssessments($request)->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();

        $sheet->setTitle('Hasil Asesmen');

        $headers = [
            'No.',
            'Tanggal Pengisian',
            'Nama Pegawai',
            'NIPIC',
            'Jenis Kelamin',
            'Kelompok Jabatan',
            'Kompleks',
            'Melanjutkan Masa Kerja',
            'Alasan Tidak Melanjutkan',
            'Melanjutkan Studi',
            'Detail Studi',
            'Mengikuti Seleksi atau Lowongan Lain',
            'Detail Instansi dan Formasi',
            'Konfirmasi Data',
            'Persetujuan Pernyataan',
        ];

        // HEADER
        foreach ($headers as $index => $header) {
            $sheet->setCellValue([$index + 1, 1], $header);
        }

        // DATA
        foreach ($assessments as $index => $assessment) {

            $row = $index + 2;

            $values = [
                $index + 1,
                $assessment->created_at?->format('d/m/Y H:i') ?? '-',
                $assessment->employee_name,
                $assessment->nipic,
                $assessment->gender,
                $assessment->job_group,
                $assessment->assigned_complex,
                $assessment->will_continue_working,
                $assessment->reason_not_continuing,
                $assessment->will_continue_study,
                $assessment->study_details,
                $assessment->will_apply_elsewhere,
                $assessment->application_details,
                $assessment->data_confirmed ? 'Ya' : 'Tidak',
                $assessment->data_declaration_agreed ? 'Ya' : 'Tidak',
            ];

            foreach ($values as $column => $value) {
                $sheet->setCellValueExplicit(
                    [$column + 1, $row],
                    (string) ($value ?? ''),
                    DataType::TYPE_STRING
                );
            }
        }

        // FORMAT HEADER
        $lastColumn = $sheet->getHighestColumn();
        $lastRow = max(2, $assessments->count() + 1);

        $sheet->getStyle("A1:{$lastColumn}1")->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '17365D'],
            ],
            'alignment' => [
                'vertical' => Alignment::VERTICAL_CENTER,
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'wrapText' => true,
            ],
        ]);

        // FORMAT ISI
        $sheet->getStyle("A2:{$lastColumn}{$lastRow}")
            ->getAlignment()
            ->setVertical(Alignment::VERTICAL_TOP);

        $sheet->getStyle("A2:{$lastColumn}{$lastRow}")
            ->getAlignment()
            ->setWrapText(true);

        // LEBAR KOLOM
        foreach (range('A', $lastColumn) as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(true);
        }

        foreach (['I', 'K', 'M'] as $column) {
            $sheet->getColumnDimension($column)->setAutoSize(false);
            $sheet->getColumnDimension($column)->setWidth(40);
        }

        $sheet->getRowDimension(1)->setRowHeight(35);

        // FREEZE HEADER DAN FILTER EXCEL
        $sheet->freezePane('A2');
        $sheet->setAutoFilter("A1:{$lastColumn}{$lastRow}");

        $filename = 'Hasil_Asesmen_ICBS_' . now()->format('Ymd_His') . '.xlsx';

        return response()->streamDownload(
            function () use ($spreadsheet) {
                $writer = new Xlsx($spreadsheet);
                $writer->save('php://output');
                $spreadsheet->disconnectWorksheets();
            },
            $filename,
            [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]
        );
    }
}