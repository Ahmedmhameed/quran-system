<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'student',
                'display_name' => 'طالب',
            ],
            [
                'name' => 'teacher',
                'display_name' => 'محفظ',
            ],
            [
                'name' => 'supervisor',
                'display_name' => 'مشرف',
            ],
            [
                'name' => 'manager',
                'display_name' => 'مدير',
            ],
            [
                'name' => 'admin',
                'display_name' => 'مدير نظام',
            ],
        ];
        foreach ($roles as $role) {
            Role::firstOrCreate($role);
        }
    }
}
