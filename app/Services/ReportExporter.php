<?php

namespace App\Services;

use App\Exports\ArrayExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ReportExporter
{
    /** @param list<array<int, mixed>> $rows
     *  @param list<string> $headings
     */
    public function excel(array $rows, array $headings, string $filename = 'reporte.xlsx')
    {
        return Excel::download(new ArrayExport($rows, $headings), $filename);
    }

    /** @param array<string, mixed> $data */
    public function pdf(string $view, array $data, string $filename = 'reporte.pdf')
    {
        return Pdf::loadView($view, $data)->download($filename);
    }
}
