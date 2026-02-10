<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'type',
        'rfid_code',
        'qr_code',
        'phone',
        'class_id',
        'teacher_role',
        'gender',
        'nisn',
        'nip_nuptk',
        'photo',
    ];
}
