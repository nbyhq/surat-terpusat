<?php

namespace App\Http\Controllers;

use App\Services\DocumentReportService;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function export(Request $request, DocumentReportService $documents): StreamedResponse
    {
        $report = $documents->get($request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]));

        $book = new Spreadsheet();
        $sheet = $book->getActiveSheet()->setTitle('Dokumen Masuk');
        $sheet->setCellValue('A1', "Daftar Dokumen Masuk {$report['from']} s.d. {$report['to']}");
        $sheet->fromArray(DocumentReportService::HEADINGS, null, 'A3');

        foreach ($report['rows'] as $r => $row) {
            foreach ($row as $c => $value) {
                // Teks ditulis eksplisit agar isian berawalan "=" tidak menjadi rumus.
                $sheet->setCellValueExplicit(
                    [$c + 1, $r + 4],
                    $value,
                    $c === 0 ? DataType::TYPE_NUMERIC : DataType::TYPE_STRING
                );
            }
        }

        $last = Coordinate::stringFromColumnIndex(count(DocumentReportService::HEADINGS));
        $end = $report['rows']->count() + 3;

        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle("A3:{$last}3")->getFont()->setBold(true);
        $sheet->getStyle("A3:{$last}{$end}")->getBorders()->getAllBorders()->setBorderStyle('thin');
        $sheet->setAutoFilter("A3:{$last}{$end}");
        $sheet->freezePane('C4');

        foreach (range(1, count(DocumentReportService::HEADINGS)) as $col) {
            $sheet->getColumnDimensionByColumn($col)->setWidth($col === 1 ? 6 : 22);
        }

        $sheet->getPageSetup()->setOrientation('landscape')->setFitToWidth(1)->setFitToHeight(0);

        return response()->streamDownload(
            fn () => (new Xlsx($book))->save('php://output'),
            "dokumen-masuk-{$report['from']}-sd-{$report['to']}.xlsx",
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }
}
