<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasFactory;
    protected $fillable = [
        'name'
    ];
    public function sections()
    {
        return $this->belongsToMany(SchoolSection::class, 'class_section')
            ->withPivot('id') // Include if you need pivot IDs
            ->withTimestamps();
    }
}
