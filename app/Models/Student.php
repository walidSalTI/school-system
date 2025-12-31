<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;


    protected $fillable = [
        'fname',
        'mname', 
        'lname',
        'phone_number',
        'fphone_number',
        'mphone_number',
        'parent_job',
        'national_id_number',
        'certificate_9',
        'certificate_12',
        'location',
        'image'
    ];

    /**
     * الحصول على الاسم الكامل للطالب
     */
    public function getFullNameAttribute()
    {
        return trim("{$this->fname} {$this->mname} {$this->lname}");
    }

    /**
     * الحصول على مسار الصورة
     */
    public function getImageUrlAttribute()
    {
        return $this->image = asset('images/students' . $this->image) ;
    }

    /**
     * الحصول على مسار شهادة الصف التاسع
     */
    public function getCertificate9UrlAttribute()
    {
        return $this->certificate_9 ? asset('certificate_9/' . $this->certificate_9) : null;
    }

    /**
     * الحصول على مسار شهادة الصف الثاني عشر
     */
    public function getCertificate12UrlAttribute()
    {
        return $this->certificate_12 ? asset('certificate_12' . $this->certificate_12) : null;
    }

    public function classSections()
{
    return $this->belongsToMany(ClassSection::class, 'class_section_students')
                ->withTimestamps();
}
}

