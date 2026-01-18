<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParentInfo extends Model
{
    use HasFactory;
    protected $fillable = [
        'student_id',
        'father_job',
        'mother_job',
        'parent_job',
    ];
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
