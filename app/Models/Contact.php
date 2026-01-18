<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_id',
        'phone_number',
        'fphone_number',
        'mphone_number',
        'pphone_number',
        // 'location',
        'region',
        'street',
        'building',
        'floor',
    ];
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
