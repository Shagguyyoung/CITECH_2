<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'user_name',
        'role',
        'action',
        'description',
        'table_name',
        'record_id',
        'ip_address',
        'location',
        'user_agent',
        'device',
        'method',
        'url',
        'status',
        'old_values',
        'new_values'
    ];

    protected $casts = [
        'old_values' => 'array',
        'new_values' => 'array'
    ];
}
