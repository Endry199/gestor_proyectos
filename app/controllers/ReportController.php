<?php
require_once __DIR__ . '/../models/ProyectoModel.php';
require_once __DIR__ . '/../models/Database.php';
require_once __DIR__ . '/../../vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ReportController
{
    protected $model;
    public function __construct()
    {
        $this->model = new ProyectoModel();
    }

    protected function ensureDependencies()
    {
        // Esta función ya no fuerza la presencia de ambas librerías;
        // los métodos individuales aplican fallback cuando falta una dependencia.
        return true;
    }

    // Reporte PDF: lista general de proyectos
    public function pdfAll()
    {
        $projects = $this->model->all(1000, 0);
        if (class_exists('\FPDF')) {
            $pdf = new \FPDF();
            $pdf->AddPage();
            $pdf->SetFont('Arial','B',14);
            $pdf->Cell(0,10,'Listado de Proyectos',0,1,'C');
            $pdf->Ln(4);
            $pdf->SetFont('Arial','',10);
            foreach ($projects as $p) {
                $pdf->MultiCell(0,7, sprintf("#%s - %s (%s)", $p['id_proyecto'], $p['nombre'], $p['estado']) );
                $pdf->Ln(2);
            }
            $pdf->Output('I', 'proyectos.pdf');
            exit;
        }

        // Fallback: plain text list if FPDF no está disponible
        header('Content-Type: text/plain; charset=utf-8');
        header('Content-Disposition: attachment; filename="proyectos.txt"');
        foreach ($projects as $p) {
            echo sprintf("#%s - %s (%s)\n", $p['id_proyecto'], $p['nombre'], $p['estado']);
        }
        exit;
    }

    // Reporte Excel (XLSX) filtrado por estado (GET ?estado=Pendiente)
    public function excelFiltered()
    {
        $estado = $_GET['estado'] ?? null;
        $items = $this->model->all(1000, 0);
        if ($estado) {
            $items = array_filter($items, function($i) use ($estado) {
                return isset($i['estado']) && $i['estado'] === $estado;
            });
        }

        if (class_exists('PhpOffice\\PhpSpreadsheet\\Spreadsheet')) {
            $spreadsheet = new Spreadsheet();
            $sheet = $spreadsheet->getActiveSheet();
            $sheet->setCellValue('A1', 'ID');
            $sheet->setCellValue('B1', 'Nombre');
            $sheet->setCellValue('C1', 'Descripcion');
            $sheet->setCellValue('D1', 'Lider');
            $sheet->setCellValue('E1', 'Estado');

            $row = 2;
            foreach ($items as $p) {
                $sheet->setCellValue('A' . $row, $p['id_proyecto']);
                $sheet->setCellValue('B' . $row, $p['nombre']);
                $sheet->setCellValue('C' . $row, $p['descripcion'] ?? '');
                $sheet->setCellValue('D' . $row, $p['id_lider']);
                $sheet->setCellValue('E' . $row, $p['estado']);
                $row++;
            }

            $writer = new Xlsx($spreadsheet);
            header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
            header('Content-Disposition: attachment; filename="proyectos.xlsx"');
            $writer->save('php://output');
            exit;
        }

        // Fallback: exportar CSV simple
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="proyectos.csv"');
        $out = fopen('php://output', 'w');
        fputcsv($out, ['ID','Nombre','Descripcion','Lider','Estado']);
        foreach ($items as $p) {
            fputcsv($out, [
                $p['id_proyecto'] ?? '',
                $p['nombre'] ?? '',
                $p['descripcion'] ?? '',
                $p['id_lider'] ?? '',
                $p['estado'] ?? '',
            ]);
        }
        fclose($out);
        exit;
    }
}
