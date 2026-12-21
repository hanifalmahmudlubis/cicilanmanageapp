<?php

namespace App\Http\Controllers;

use App\Models\Installment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportController extends Controller
{
    public function excel(Request $request, int $id)
    {
        $installment = $this->find($request, $id);
        $sheet = ($book = new Spreadsheet)->getActiveSheet()->setTitle('Cicilan');
        $money = '"Rp"#,##0';

        $summary = [
            ['Cicilan', $installment->name],
            ['Kreditur', $installment->creditor ?? '-'],
            ['Nominal / bulan', $installment->monthly_amount],
            ['Tenor (bulan)', $installment->tenor_months],
            ['Tanggal mulai', $installment->start_date->format('d/m/Y')],
            ['Total tagihan', $installment->total()],
            ['Sudah dibayar', $installment->paid()],
            ['Sisa', $installment->remaining()],
            ['Status', $installment->isPaidOff() ? 'Lunas' : 'Berjalan ('.$installment->monthsPaid().'/'.$installment->tenor_months.' bulan)'],
        ];
        $sheet->fromArray($summary, null, 'A1');
        foreach ([3, 6, 7, 8] as $row) {
            $sheet->getStyle("B$row")->getNumberFormat()->setFormatCode($money);
        }
        $sheet->getStyle('A1:A9')->getFont()->setBold(true);

        $head = 11;
        $sheet->fromArray(['No', 'Tanggal bayar', 'Nominal', 'Catatan', 'Bukti'], null, "A$head");
        $sheet->getStyle("A$head:E$head")->getFont()->setBold(true);

        foreach ($installment->payments as $i => $payment) {
            $row = $head + 1 + $i;
            $sheet->fromArray([$i + 1, $payment->paid_at->format('d/m/Y'), $payment->amount, $payment->notes ?? ''], null, "A$row");
            $sheet->getStyle("C$row")->getNumberFormat()->setFormatCode($money);

            if ($path = $this->proofFile($payment->proof_path)) {
                $sheet->getRowDimension($row)->setRowHeight(120);
                $drawing = new Drawing;
                $drawing->setPath($path)->setHeight(150)->setCoordinates("E$row")->setOffsetX(4)->setOffsetY(4)->setWorksheet($sheet);
            } else {
                $sheet->setCellValue("E$row", '-');
            }
        }

        foreach (['A' => 18, 'B' => 30, 'C' => 16, 'D' => 30, 'E' => 32] as $col => $width) {
            $sheet->getColumnDimension($col)->setWidth($width);
        }
        $sheet->getStyle("A$head:E".($head + $installment->payments->count()))->getAlignment()->setVertical('top');

        return response()->streamDownload(
            fn () => (new Xlsx($book))->save('php://output'),
            $this->filename($installment, 'xlsx'),
            ['Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'],
        );
    }

    public function pdf(Request $request, int $id)
    {
        $installment = $this->find($request, $id);

        // Embed proofs as data URIs so DomPDF never needs file or remote access.
        $proofs = $installment->payments->mapWithKeys(function ($payment) {
            $path = $this->proofFile($payment->proof_path);

            return [$payment->id => $path ? 'data:'.mime_content_type($path).';base64,'.base64_encode(file_get_contents($path)) : null];
        });

        return Pdf::loadView('exports.pdf', compact('installment', 'proofs'))
            ->setPaper('a4')
            ->download($this->filename($installment, 'pdf'));
    }

    private function find(Request $request, int $id): Installment
    {
        return $request->user()->installments()->with('payments')->findOrFail($id);
    }

    private function proofFile(?string $proofPath): ?string
    {
        return $proofPath && Storage::exists($proofPath) ? Storage::path($proofPath) : null;
    }

    private function filename(Installment $installment, string $ext): string
    {
        return 'cicilan-'.Str::slug($installment->name).'-'.now()->format('Ymd').'.'.$ext;
    }
}
