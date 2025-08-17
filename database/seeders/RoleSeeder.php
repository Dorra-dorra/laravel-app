<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Role::create([
            'name' => 'admin',
            'description' => 'Administrateur du système'
        ]);

        Role::create([
            'name' => 'teacher',
            'description' => 'Enseignant'
        ]);

        Role::create([
            'name' => 'student',
            'description' => 'Élève'
        ]);
    }
}
