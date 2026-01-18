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
        'mother_fname',
        'mother_lname',
        'birth_date',
        'birth_place',
        'national_id_number',
        'image',
        'khanah_name',
        'khanah_number',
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

    public function contact()
    {
        return $this->hasOne(Contact::class);
    }
    public function parentInfo()
    {
        return $this->hasOne(ParentInfo::class);
    }
    public function academicRecord()
    {
        return $this->hasOne(AcademicRecord::class);
    }
    public function certificate(){
        return $this->hasOne(Certificate::class);
    }
    public function classSections()
{
    return $this->belongsToMany(ClassSection::class, 'class_section_students')
                ->withTimestamps();
}

}

