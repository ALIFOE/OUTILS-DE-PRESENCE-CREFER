<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TeacherSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $teachers = [
            [
                'name' => 'Prof. Jean Dupont',
                'email' => 'jean.dupont@crefer.com',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'is_active' => true,
            ],
            [
                'name' => 'Prof. Marie Martin',
                'email' => 'marie.martin@crefer.com',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'is_active' => true,
            ],
            [
                'name' => 'Prof. Pierre Bernard',
                'email' => 'pierre.bernard@crefer.com',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'is_active' => true,
            ],
            [
                'name' => 'Prof. Sophie Laurent',
                'email' => 'sophie.laurent@crefer.com',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'is_active' => true,
            ],
        ];

        foreach ($teachers as $teacher) {
            User::firstOrCreate(
                ['email' => $teacher['email']],
                $teacher
            );
        }
    }
}
