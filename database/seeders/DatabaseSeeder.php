<?php
use Illuminate\Database\Seeder;
use Database\Seeders\CircleAffiliationsSeeder;
use Database\Seeders\CircleTypeSeeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\TajweedCourseSeeder;


class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,

            CircleAffiliationsSeeder::class,
            CircleTypeSeeder::class,

            TajweedCourseSeeder::class,
        ]);
    }
}