<?php

namespace App\Imports;

use App\Models\Profile;
use App\Models\Classroom;
use App\Models\Cycle;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;

class StudentImport
{
    protected $classroom;
    protected $cycle;
    protected $results = [
        'success' => 0,
        'failed' => 0,
        'errors' => [],
    ];

    public function __construct($classroomId, $cycleId)
    {
        $this->classroom = Classroom::find($classroomId);
        $this->cycle = Cycle::find($cycleId);

        if (!$this->classroom) {
            throw new \Exception('Salle de cours non trouvée');
        }
        if (!$this->cycle) {
            throw new \Exception('Cycle non trouvé');
        }
    }

    /**
     * Process the uploaded file
     */
    public function import($file): array
    {
        try {
            // Lecture du fichier Excel
            $spreadsheet = \PhpOffice\PhpSpreadsheet\IOFactory::load($file);
            $worksheet = $spreadsheet->getActiveSheet();
            
            $rows = $worksheet->toArray();
            
            // Skip header row
            array_shift($rows);
            
            foreach ($rows as $index => $row) {
                $rowNumber = $index + 2; // +2 car on a skipé la première ligne et l'index commence à 0
                
                try {
                    // Skip empty rows
                    if (!$row[0] && !$row[1] && !$row[2]) {
                        continue;
                    }
                    
                    $this->processRow($row, $rowNumber);
                } catch (\Exception $e) {
                    $this->results['failed']++;
                    $this->results['errors'][] = [
                        'row' => $rowNumber,
                        'message' => $e->getMessage(),
                    ];
                }
            }
            
            return $this->results;
        } catch (\Exception $e) {
            throw new \Exception('Erreur lors de la lecture du fichier: ' . $e->getMessage());
        }
    }

    /**
     * Process a single row
     */
    private function processRow($row, $rowNumber): void
    {
        // Expected columns: first_name, last_name, email, phone, sex, dob, pob, nationality
        $firstName = trim($row[0] ?? '');
        $lastName = trim($row[1] ?? '');
        $email = trim($row[2] ?? '');
        $phone = trim($row[3] ?? '');
        $sex = trim($row[4] ?? '');
        $dob = trim($row[5] ?? '');
        $pob = trim($row[6] ?? '');
        $nationality = trim($row[7] ?? '');

        // Validation
        if (!$firstName || !$lastName) {
            throw new \Exception('Prénom et nom sont obligatoires');
        }

        // Check if email already exists
        $existingProfile = Profile::where('email', $email)->first();
        if ($existingProfile) {
            throw new \Exception("L'email '{$email}' existe déjà");
        }

        // Create or update user
        $user = User::where('email', $email)->first();
        if (!$user && $email) {
            $user = User::create([
                'name' => "{$firstName} {$lastName}",
                'email' => $email,
                'password' => bcrypt('password123'), // Default password
                'role' => 'student',
                'email_verified_at' => now(),
            ]);
        }

        // Create profile
        Profile::create([
            'user_id' => $user->id ?? null,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email,
            'phone' => $phone || null,
            'sex' => $sex || null,
            'dob' => $this->parseDate($dob) || null,
            'pob' => $pob || null,
            'nationality' => $nationality || null,
            'classroom_id' => $this->classroom->id,
            'cycle_id' => $this->cycle->id,
            'user_type' => 'student',
        ]);

        $this->results['success']++;
    }

    /**
     * Parse date in various formats
     */
    private function parseDate($date): ?string
    {
        if (!$date) return null;

        try {
            // Try to parse the date
            if (is_numeric($date)) {
                // Excel date format (serial number)
                $date = \Carbon\Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($date))->format('Y-m-d');
            } else {
                // String format - try various formats
                $formats = ['d/m/Y', 'd-m-Y', 'Y-m-d', 'd/m/Y H:i', 'd-m-Y H:i'];
                foreach ($formats as $format) {
                    try {
                        $date = \Carbon\Carbon::createFromFormat($format, $date)->format('Y-m-d');
                        break;
                    } catch (\Exception $e) {
                        continue;
                    }
                }
            }
            return $date;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Get import results
     */
    public function getResults(): array
    {
        return $this->results;
    }
}
