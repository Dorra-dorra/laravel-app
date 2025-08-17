<?php

namespace Database\Seeders;

use App\Models\SchoolClass;
use Illuminate\Database\Seeder;

class SchoolClassSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $classes = [
            ['name' => '6ème A', 'level' => '6ème'],
            ['name' => '6ème B', 'level' => '6ème'],
            ['name' => '5ème A', 'level' => '5ème'],
            ['name' => '5ème B', 'level' => '5ème'],
            ['name' => '4ème A', 'level' => '4ème'],
            ['name' => '4ème B', 'level' => '4ème'],
            ['name' => '3ème A', 'level' => '3ème'],
            ['name' => '3ème B', 'level' => '3ème'],
        ];

        foreach ($classes as $class) {
            SchoolClass::create($class);
        }
    }
}
