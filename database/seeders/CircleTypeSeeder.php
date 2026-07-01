<?php

namespace Database\Seeders;


use App\Models\Circle\CircleAffiliation;
use App\Models\Circle\CircleType;
use Illuminate\Database\Seeder;

class CircleTypeSeeder extends Seeder
{
    public function run(): void
    {
        $darAlQuran = CircleAffiliation::where('name', "dar_al_quran")->first();
        $awqaf = CircleAffiliation::where('name', "awqaf")->first();

        $types = [
            [
                'affiliation_id' => $darAlQuran->id,
                'name' => 'متطوعة',
            ],
            [
                'affiliation_id' => $darAlQuran->id,
                'name' => 'مكفولة',
            ],
            [
                'affiliation_id' => $darAlQuran->id,
                'name' => 'شفيع',
            ],
            [
                'affiliation_id' => $darAlQuran->id,
                'name' => 'منتدى حفاظ',
            ],

            [
                'affiliation_id' => $awqaf->id,
                'name' => 'متطوعة',
            ],
            [
                'affiliation_id' => $awqaf->id,
                'name' => 'مكفولة',
            ],
            [
                'affiliation_id' => $awqaf->id,
                'name' => 'ديوان حفاظ',
            ],
        ];

        foreach ($types as $type) {
            CircleType::firstOrCreate($type);
        }
    }
}