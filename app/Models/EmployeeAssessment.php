<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class EmployeeAssessment extends Model
{
    protected $fillable = [
        'employee_id',

        // Snapshot identitas pegawai
        'employee_name',
        'gender',
        'job_group',
        'assigned_complex',
        'nipic',

        // Jawaban asesmen
        'will_continue_working',
        'reason_not_continuing',
        'will_continue_study',
        'study_details',
        'will_apply_elsewhere',
        'application_details',

        // Pernyataan
        'data_confirmed',
        'data_declaration_agreed',
    ];

    protected function casts(): array
    {
        return [
            'data_confirmed' => 'boolean',
            'data_declaration_agreed' => 'boolean',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}