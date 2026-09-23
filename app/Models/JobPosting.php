<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobPosting extends Model
{
    protected $fillable = [
        'formasi',
        'bagian',
        'bidang_studi',
        'deskripsi',
        'opened_at',
        'closed_at',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'opened_at' => 'date',
            'closed_at' => 'date',
            'is_active' => 'boolean',
        ];
    }

    /* Applications */
    public function applications(): HasMany
    {
        return $this->hasMany(Application::class, 'job_posting_id');
    }
}