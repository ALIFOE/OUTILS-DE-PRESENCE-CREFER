<?php

namespace App\Http\Controllers;

use App\Models\Classroom;
use App\Models\Cycle;
use App\Imports\StudentImport;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class ImportStudentController extends Controller
{
    /**
     * Show the import form
     */
    public function showForm(): View
    {
        $this->authorize('create', \App\Models\Profile::class);

        return view('admin.import-students', [
            'classrooms' => Classroom::orderBy('name')->get(),
            'cycles' => Cycle::orderBy('name')->get(),
        ]);
    }

    /**
     * Handle the file import
     */
    public function import(Request $request): RedirectResponse
    {
        $this->authorize('create', \App\Models\Profile::class);

        $validated = $request->validate([
            'classroom_id' => ['required', 'exists:st_classrooms,id'],
            'cycle_id' => ['required', 'exists:st_cycles,id'],
            'file' => ['required', 'file', 'mimes:xlsx,xls,csv'],
        ], [
            'classroom_id.required' => 'Sélectionnez une salle de cours',
            'cycle_id.required' => 'Sélectionnez un cycle',
            'file.required' => 'Sélectionnez un fichier',
            'file.mimes' => 'Le fichier doit être au format Excel (.xlsx, .xls) ou CSV',
        ]);

        try {
            $importer = new StudentImport($validated['classroom_id'], $validated['cycle_id']);
            $results = $importer->import($request->file('file')->getPathname());

            // Prepare success message
            $message = "Import terminé: {$results['success']} étudiants importés avec succès";
            
            if ($results['failed'] > 0) {
                $message .= ", {$results['failed']} erreur(s)";
            }

            return redirect()->route('admin.import-students')
                ->with('success', $message)
                ->with('results', $results);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erreur lors de l\'import: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Download the template file
     */
    public function downloadTemplate()
    {
        $this->authorize('create', \App\Models\Profile::class);

        try {
            $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();

            // Set headers
            $headers = ['Prénom', 'Nom', 'Email', 'Téléphone', 'Sexe', 'Date de Naissance', 'Lieu de Naissance', 'Nationalité'];
            foreach ($headers as $index => $header) {
                $sheet->setCellValueByColumnAndRow($index + 1, 1, $header);
            }

            // Style headers
            $sheet->getStyle('A1:H1')->getFont()->setBold(true);
            $sheet->getStyle('A1:H1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID);
            $sheet->getStyle('A1:H1')->getFill()->getStartColor()->setARGB('FFD3D3D3');

            // Add example rows
            $sheet->setCellValue('A2', 'Jean');
            $sheet->setCellValue('B2', 'Dupont');
            $sheet->setCellValue('C2', 'jean.dupont@example.com');
            $sheet->setCellValue('D2', '+33612345678');
            $sheet->setCellValue('E2', 'M');
            $sheet->setCellValue('F2', '01/01/2005');
            $sheet->setCellValue('G2', 'Paris');
            $sheet->setCellValue('H2', 'Français');

            // Set column widths
            $sheet->getColumnDimension('A')->setWidth(15);
            $sheet->getColumnDimension('B')->setWidth(15);
            $sheet->getColumnDimension('C')->setWidth(25);
            $sheet->getColumnDimension('D')->setWidth(15);
            $sheet->getColumnDimension('E')->setWidth(10);
            $sheet->getColumnDimension('F')->setWidth(15);
            $sheet->getColumnDimension('G')->setWidth(15);
            $sheet->getColumnDimension('H')->setWidth(15);

            $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
            $filename = 'modele_import_etudiants_' . now()->format('Y-m-d-His') . '.xlsx';

            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment;filename="' . $filename . '"');
            header('Cache-Control: max-age=0');

            $writer->save('php://output');
            exit;
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors du téléchargement: ' . $e->getMessage());
        }
    }
}
