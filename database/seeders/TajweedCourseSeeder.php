<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TajweedCourse;

class TajweedCourseSeeder extends Seeder
{
    public function run(): void
    {
        $courses = [
            [
                'name' => 'noorania',
                'display_name' => 'نورانية',
                'level' => 1,
            ],
            [
                'name' => 'taheelia',
                'display_name' => 'تأهيلية',
                'level' => 2,
            ],
            [
                'name' => 'tamhidia',
                'display_name' => 'تمهيدية',
                'level' => 3,
            ],
            [
                'name' => 'alia',
                'display_name' => 'عليا',
                'level' => 4,
            ],
            [
                'name' => 'taheel_sanad',
                'display_name' => 'تأهيل سند',
                'level' => 5,
            ],
            [
                'name' => 'sanad',
                'display_name' => 'سند',
                'level' => 6,
            ],
        ];

        foreach ($courses as $course) {
            TajweedCourse::firstOrCreate($course);
        }
    }
}