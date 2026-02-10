<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AttendanceRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'member_id',
        'timestamp',
        'status',
        'method',
        'scan_type',
        'verified_by_user_id',
    ];

    protected $casts = [
        'timestamp' => 'datetime',
    ];
}
