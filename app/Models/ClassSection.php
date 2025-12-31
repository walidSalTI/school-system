<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClassSection extends Model
{
    use HasFactory;
    protected $table = 'class_section';
    protected $fillable = [
        'class_id',
        'seciton_id',
    ];
    public function schoolClass()
    {
        return $this->belongsTo(SchoolClass::class, 'school_class_id');
    }

    public function schoolSection()
    {
        return $this->belongsTo(SchoolSection::class, 'school_section_id');
    }
    public function students()
{
    return $this->belongsToMany(Student::class, 'class_section_students')
                ->withTimestamps();
}
}
