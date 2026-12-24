<?php

namespace Database\Seeders;

use App\Models\ClassLevel;
use Illuminate\Database\Seeder;

class ClassLevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['name' => 'Kelas 1', 'level_number' => 1],
            ['name' => 'Kelas 2', 'level_number' => 2],
            ['name' => 'Kelas 3', 'level_number' => 3],
            ['name' => 'Kelas 4', 'level_number' => 4],
            ['name' => 'Kelas 5', 'level_number' => 5],
            ['name' => 'Kelas 6', 'level_number' => 6],
        ];

        foreach ($levels as $level) {
            ClassLevel::updateOrCreate(
                ['level_number' => $level['level_number']],
                ['name' => $level['name']]
            );
        }
    }
}
