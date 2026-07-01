<?php

namespace Database\Seeders;

use App\Models\Circle\CircleAffiliation;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CircleAffiliationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $affiliations = [
            [
                'name' => 'dar_al_quran',
                'display_name' => 'دار القرآن',
            ],
            [
                'name' => 'awqaf',
                'display_name' => 'الأوقاف',
            ],
        ];

        foreach ($affiliations as $affiliation) {
            CircleAffiliation::firstOrCreate($affiliation);
        }
    }
}
