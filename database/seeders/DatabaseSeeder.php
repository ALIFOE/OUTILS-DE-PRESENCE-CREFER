<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Cycle;
use App\Models\Classroom;
use App\Models\Course;
use App\Models\AcademicYear;
use App\Models\Hour;
use App\Models\Profile;
use App\Models\ProfileAcademicYear;
use App\Models\Practice;
use App\Models\Permission;
use App\Models\Internship;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user (keep legacy user)
        User::create([
            'name' => 'Administrateur',
            'email' => 'admin@crefer.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create regular user (keep legacy user)
        User::create([
            'name' => 'Utilisateur',
            'email' => 'user@crefer.com',
            'password' => bcrypt('password'),
            'role' => 'user',
            'is_active' => true,
        ]);

        // Create teachers
        $this->call(TeacherSeeder::class);

        // Create sample students
        $students = [
            [
                'first_name' => 'Jean',
                'last_name' => 'Dupont',
                'email' => 'jean.dupont@email.com',
                'phone' => '0612345678',
                'registration_number' => 'STU001',
                'date_of_birth' => '2003-05-15',
                'address' => '123 Rue de Paris',
                'city' => 'Paris',
                'postal_code' => '75001',
                'status' => 'active',
                'enrollment_date' => Carbon::now()->subMonths(6),
            ],
            [
                'first_name' => 'Marie',
                'last_name' => 'Martin',
                'email' => 'marie.martin@email.com',
                'phone' => '0698765432',
                'registration_number' => 'STU002',
                'date_of_birth' => '2002-08-22',
                'address' => '456 Avenue des Champs',
                'city' => 'Lyon',
                'postal_code' => '69000',
                'status' => 'active',
                'enrollment_date' => Carbon::now()->subMonths(6),
            ],
            [
                'first_name' => 'Pierre',
                'last_name' => 'Bernard',
                'email' => 'pierre.bernard@email.com',
                'phone' => '0645678901',
                'registration_number' => 'STU003',
                'date_of_birth' => '2004-02-10',
                'address' => '789 Rue de Lyon',
                'city' => 'Marseille',
                'postal_code' => '13000',
                'status' => 'active',
                'enrollment_date' => Carbon::now()->subMonths(4),
            ],
            [
                'first_name' => 'Sophie',
                'last_name' => 'Leclerc',
                'email' => 'sophie.leclerc@email.com',
                'phone' => '0756234567',
                'registration_number' => 'STU004',
                'date_of_birth' => '2003-11-18',
                'address' => '321 Boulevard Saint-Germain',
                'city' => 'Paris',
                'postal_code' => '75006',
                'status' => 'active',
                'enrollment_date' => Carbon::now()->subMonths(3),
            ],
            [
                'first_name' => 'Thomas',
                'last_name' => 'Moreau',
                'email' => 'thomas.moreau@email.com',
                'phone' => '0634567890',
                'registration_number' => 'STU005',
                'date_of_birth' => '2002-03-25',
                'address' => '555 Chemin de la Route',
                'city' => 'Toulouse',
                'postal_code' => '31000',
                'status' => 'active',
                'enrollment_date' => Carbon::now()->subMonths(5),
            ],
        ];

        foreach ($students as $studentData) {
            Student::create($studentData);
        }

        // Create sample courses
        $courses = [
            [
                'name' => 'Développement Web avec Laravel',
                'description' => 'Formation complète au framework Laravel pour le développement web',
                'code' => 'DEV-LAR-001',
                'duration_hours' => 40,
                'start_date' => Carbon::now()->subMonth(),
                'end_date' => Carbon::now()->addMonths(2),
                'status' => 'ongoing',
            ],
            [
                'name' => 'Bases de Données SQL',
                'description' => 'Apprentissage des bases de données relationnelles avec MySQL',
                'code' => 'BD-SQL-001',
                'duration_hours' => 35,
                'start_date' => Carbon::now()->subWeeks(2),
                'end_date' => Carbon::now()->addMonths(3),
                'status' => 'ongoing',
            ],
            [
                'name' => 'JavaScript Avancé',
                'description' => 'Maîtriser JavaScript pour le développement frontend',
                'code' => 'JS-ADV-001',
                'duration_hours' => 30,
                'start_date' => Carbon::now()->addWeeks(2),
                'end_date' => Carbon::now()->addMonths(2),
                'status' => 'scheduled',
            ],
            [
                'name' => 'Bootstrap et Responsive Design',
                'description' => 'Créer des sites web responsifs avec Bootstrap',
                'code' => 'BOOT-RES-001',
                'duration_hours' => 25,
                'start_date' => Carbon::now()->subMonth(),
                'end_date' => Carbon::now()->addMonth(),
                'status' => 'ongoing',
            ],
        ];

        foreach ($courses as $courseData) {
            Course::create($courseData);
        }

        // Assign teachers to courses
        $teachers = User::where('role', 'teacher')->get();
        $courses = Course::all();
        $teacherIndex = 0;

        foreach ($courses as $course) {
            $course->update([
                'teacher_id' => $teachers[$teacherIndex % $teachers->count()]->id,
            ]);
            $teacherIndex++;
        }

        // Enroll students in courses
        $students = Student::all();
        $courses = Course::all();

        foreach ($students as $student) {
            $enrolledCourses = $courses->random(rand(2, 3));
            foreach ($enrolledCourses as $course) {
                $student->courses()->attach($course->id, [
                    'enrollment_status' => 'active',
                    'enrollment_date' => Carbon::now()->subWeeks(rand(1, 8)),
                ]);
            }
        }

        // Create class sessions
        $courses = Course::all();
        foreach ($courses as $course) {
            for ($i = 0; $i < 8; $i++) {
                ClassSession::create([
                    'course_id' => $course->id,
                    'session_date' => Carbon::now()->addDays($i * 7),
                    'start_time' => '09:00',
                    'end_time' => '11:00',
                    'location' => 'Salle ' . rand(1, 5),
                    'notes' => 'Cours du ' . Carbon::now()->addDays($i * 7)->format('d/m/Y'),
                    'status' => Carbon::now()->addDays($i * 7)->isPast() ? 'completed' : 'scheduled',
                ]);
            }
        }

        // Create attendance records
        $sessions = ClassSession::where('status', 'completed')->get();
        foreach ($sessions as $session) {
            $course = $session->course;
            $enrolledStudents = $course->students()
                ->where('course_student.enrollment_status', 'active')
                ->get();

            foreach ($enrolledStudents as $student) {
                Attendance::create([
                    'student_id' => $student->id,
                    'class_session_id' => $session->id,
                    'status' => collect(['present', 'absent', 'late', 'excused'])->random(),
                    'remarks' => rand(0, 1) ? 'Remarque test' : null,
                ]);
            }
        }
    }
}
