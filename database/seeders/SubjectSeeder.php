<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
                $subjects = [
            ['name_ar' => 'علوم',      'max_mark' => 100],
            ['name_ar' => 'رياضيات',   'max_mark' => 100],
            ['name_ar' => 'فيزياء',    'max_mark' => 100],
            ['name_ar' => 'كيمياء',    'max_mark' => 100],
            ['name_ar' => 'انكليزي',   'max_mark' => 100],
            ['name_ar' => 'فرنسي',     'max_mark' => 100],
            ['name_ar' => 'عربي',      'max_mark' => 100],
            ['name_ar' => 'ديانة',     'max_mark' => 100],
        ];

        DB::table('subjects')->insert($subjects);
    }
}
