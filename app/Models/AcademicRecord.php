<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AcademicRecord extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_id',
        'previous_school',
        'previous_class',
        'previous_class_mark',
        'class_9_mark',
        'previous_school_location',
        'transfer_reasons',
        'previous_certificate_path',
        'certificate_9_path',
    ];
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
