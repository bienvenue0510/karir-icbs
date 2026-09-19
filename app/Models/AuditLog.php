<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'admin_name',
        'action',
        'target_type',
        'target_id',
        'target_name',
        'description',
    ];
}