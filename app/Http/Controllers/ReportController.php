<?php

namespace App\Http\Controllers;

use App\Http\Requests\ReportPeriodRequest;
use App\Models\ActivityLog;
use App\Services\DocumentReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function export(
        ReportPeriodRequest $request,
        DocumentReportService $documents
    ): StreamedResponse|RedirectResponse {
        $from = $request->periodStart();
        $to = $request->periodEnd();
        $fromDate = $from->toDateString();
        $toDate = $to->toDateString();

        $query = $documents->query($from, $to);
        $total = (clone $query)->reorder()->count();
        $limit = $documents->maxExportRows();

        if ($total > $limit) {
            return redirect()
                ->route('operator.reports.preview', ['from' => $fromDate, 'to' => $toDate])
                ->withErrors([
                    'period' => 'Periode ini memuat '.number_format($total, 0, ',', '.').' dokumen, melebihi batas '
                        .number_format($limit, 0, ',', '.').' dokumen per file Excel. Persempit periode laporan.',
                ]);
        }

        ActivityLog::create([
            'user_id' => $request->user()->id,
            'action' => 'report.exported',
            'details' => ['from' => $fromDate, 'to' => $toDate, 'rows' => $total],
            'ip_address' => $request->ip(),
        ]);

        set_time_limit(120);

        $book = new Spreadsheet();
        $sheet = $book->getActiveSheet()->setTitle('Dokumen Masuk');
        $sheet->setCellValue('A1', "Daftar Dokumen Masuk {$fromDate} s.d. {$toDate}");
        $sheet->fromArray(DocumentReportService::HEADINGS, null, 'A3');

        $rowNumber = 4;
        $number = 0;

        foreach ($query->lazy(500) as $item) {
            $number++;

            foreach ($documents->row($item, $number) as $column => $value) {
                // Teks ditulis eksplisit agar isian berawalan "=" tidak menjadi rumus.
                $sheet->setCellValueExplicit(
                    [$column + 1, $rowNumber],
                    $value,
                    $column === 0 ? DataType::TYPE_NUMERIC : DataType::TYPE_STRING
                );
            }

            $rowNumber++;
        }

        $last = Coordinate::stringFromColumnIndex(count(DocumentReportService::HEADINGS));
        $end = $rowNumber - 1;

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
            function () use ($book, $total): void {
                (new Xlsx($book))->save('php://output');

                Log::info('Ekspor laporan selesai.', [
                    'rows' => $total,
                    'peak_memory_mb' => round(memory_get_peak_usage(true) / 1048576, 1),
                ]);
            },
            "dokumen-masuk-{$fromDate}-sd-{$toDate}.xlsx",
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet']
        );
    }
}
