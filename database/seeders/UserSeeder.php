<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\SchoolClass;
use Illuminate\Support\Facades\Hash;

use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $adminRole = Role::where("name", "admin")->first();
        $teacherRole = Role::where("name", "teacher")->first();
        $studentRole = Role::where("name", "student")->first();
        $class6A = SchoolClass::where("name", "6ème A")->first();

        // Admin
        User::create([
            "name" => "Admin Principal",
            "email" => "admin@school.com",
            "password" => Hash::make("password"),
            "role_id" => $adminRole->id,
            "phone" => "0123456789",
            "birth_date" => "1980-01-01",
            "address" => "123 Rue de l\'École"
        ]);

        // Teachers
        User::create([
            "name" => "Marie Dupont",
            "email" => "marie.dupont@school.com",
            "password" => Hash::make("password"),
            "role_id" => $teacherRole->id,
            "phone" => "0123456790",
            "birth_date" => "1985-05-15",
            "address" => "456 Avenue des Professeurs"
        ]);

        User::create([
            "name" => "Jean Martin",
            "email" => "jean.martin@school.com",
            "password" => Hash::make("password"),
            "role_id" => $teacherRole->id,
            "phone" => "0123456791",
            "birth_date" => "1982-08-20",
            "address" => "789 Boulevard des Enseignants"
        ]);

        // Students
        User::create([
            "name" => "Lucas Durand",
            "email" => "lucas.durand@school.com",
            "password" => Hash::make("password"),
            "role_id" => $studentRole->id,
            "class_id" => $class6A->id,
            "phone" => "0123456792",
            "birth_date" => "2010-03-10",
            "address" => "321 Rue des Élèves"
        ]);

        User::create([
            "name" => "Emma Leroy",
            "email" => "emma.leroy@school.com",
            "password" => Hash::make("password"),
            "role_id" => $studentRole->id,
            "class_id" => $class6A->id,
            "phone" => "0123456793",
            "birth_date" => "2010-07-22",
            "address" => "654 Avenue des Étudiants"
        ]);
    }
}
