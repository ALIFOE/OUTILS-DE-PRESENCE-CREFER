<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@crefer.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create teacher user
        User::create([
            'name' => 'Enseignant',
            'email' => 'teacher@crefer.com',
            'password' => bcrypt('password'),
            'role' => 'teacher',
            'is_active' => true,
        ]);

        // Create another teacher
        User::create([
            'name' => 'Professeur Dupont',
            'email' => 'dupont@crefer.com',
            'password' => bcrypt('password'),
            'role' => 'teacher',
            'is_active' => true,
        ]);

        // Create student user
        User::create([
            'name' => 'Étudiant',
            'email' => 'student@crefer.com',
            'password' => bcrypt('password'),
            'role' => 'student',
            'is_active' => true,
        ]);

        // Create teachers seeder
        $this->call(TeacherSeeder::class);
    }
}
