<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DefaultUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Créer l'utilisateur ADMIN
        $adminUser = User::create([
            'name' => 'Administrateur',
            'email' => 'admin@crefer.local',
            'password' => Hash::make('admin123'),
            'email_verified_at' => now(),
        ]);

        Profile::create([
            'user_id' => $adminUser->id,
            'email' => 'admin@crefer.local',
            'phone' => '+229 1234567',
            'first_name' => 'Admin',
            'last_name' => 'CREFER',
            'user_type' => 'admin',
            'address' => [
                'street' => 'Rue Administration',
                'city' => 'Cotonou',
                'country' => 'Benin'
            ],
            'emergency' => [
                'contact_name' => 'Emergency',
                'contact_phone' => '+229 9876543'
            ]
        ]);

        // Créer l'utilisateur CLIENT (étudiant)
        $clientUser = User::create([
            'name' => 'Client Etudiant',
            'email' => 'client@crefer.local',
            'password' => Hash::make('client123'),
            'email_verified_at' => now(),
        ]);

        Profile::create([
            'user_id' => $clientUser->id,
            'email' => 'client@crefer.local',
            'phone' => '+229 9876543',
            'first_name' => 'Jean',
            'last_name' => 'DUPONT',
            'user_type' => 'student',
            'sex' => 'M',
            'dob' => '2005-01-15',
            'pob' => 'Cotonou',
            'nationality' => 'Béninoise',
            'address' => [
                'street' => 'Rue de l\'Étudiant',
                'city' => 'Cotonou',
                'country' => 'Benin'
            ],
            'emergency' => [
                'contact_name' => 'Parent',
                'contact_phone' => '+229 1122334'
            ]
        ]);

        // Créer un utilisateur PROFESSEUR
        $teacherUser = User::create([
            'name' => 'Professeur Enseignant',
            'email' => 'teacher@crefer.local',
            'password' => Hash::make('teacher123'),
            'email_verified_at' => now(),
        ]);

        Profile::create([
            'user_id' => $teacherUser->id,
            'email' => 'teacher@crefer.local',
            'phone' => '+229 5566778',
            'first_name' => 'Marie',
            'last_name' => 'MARTIN',
            'user_type' => 'teacher',
            'sex' => 'F',
            'dob' => '1990-05-20',
            'pob' => 'Porto-Novo',
            'nationality' => 'Béninoise',
            'subjects_taught' => 'Mathématiques, Physique',
            'last_degree' => 'Master',
            'degree_date' => '2015-06-30',
            'address' => [
                'street' => 'Rue des Professeurs',
                'city' => 'Porto-Novo',
                'country' => 'Benin'
            ],
            'emergency' => [
                'contact_name' => 'Conjoint',
                'contact_phone' => '+229 3344556'
            ]
        ]);

        $this->command->info('✅ 3 utilisateurs créés avec succès!');
        $this->command->warn('');
        $this->command->line('📝 IDENTIFIANTS DE CONNEXION:');
        $this->command->line('');
        $this->command->info('👤 ADMIN');
        $this->command->line('   Email:    admin@crefer.local');
        $this->command->line('   Password: admin123');
        $this->command->line('');
        $this->command->info('👤 CLIENT (Étudiant)');
        $this->command->line('   Email:    client@crefer.local');
        $this->command->line('   Password: client123');
        $this->command->line('');
        $this->command->info('👤 PROFESSEUR');
        $this->command->line('   Email:    teacher@crefer.local');
        $this->command->line('   Password: teacher123');
    }
}
