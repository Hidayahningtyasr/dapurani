<?php

namespace App\Exports;

use App\Models\Purchase;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Carbon\Carbon;

class PurchasesReport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        Carbon::setLocale('id');
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        return Purchase::with('supplier')
            ->whereBetween('date', [$this->startDate->startOfDay(), $this->endDate->endOfDay()])
            ->orderBy('date', 'desc')
            ->get();
    }

    public function map($purchase): array
    {
        return [
            Carbon::parse($purchase->date)->format('d/m/Y'),
            $purchase->purchase_number,
            $purchase->supplier->name,
            $purchase->total_amount,
            $this->getStatusText($purchase->status)
        ];
    }

    protected function getStatusText($status)
    {
        $statuses = [
            'pending' => 'Menunggu',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan'
        ];

        return $statuses[$status] ?? $status;
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        
        // Style untuk judul DAPURANI
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 18,
                'color' => ['rgb' => '000000']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);
        
        // Style untuk judul laporan
        $sheet->mergeCells('A2:E2');
        $sheet->getStyle('A2')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => '000000']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);
        
        // Style untuk rentang tanggal
        $sheet->mergeCells('A3:E3');
        $sheet->getStyle('A3')->applyFromArray([
            'font' => [
                'size' => 12,
                'color' => ['rgb' => '666666']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);
        
        // Style untuk dicetak oleh
        $sheet->mergeCells('A4:E4');
        $sheet->getStyle('A4')->applyFromArray([
            'font' => [
                'size' => 11,
                'italic' => true,
                'color' => ['rgb' => '666666']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ]
        ]);
        
        // Style untuk header tabel
        $sheet->getStyle('A6:E6')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF']
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4CAF50']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);
        
        // Style untuk isi tabel
        $sheet->getStyle('A7:E' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'DDDDDD']
                ]
            ]
        ]);
        
        // Format angka untuk kolom total
        $sheet->getStyle('D7:D' . $lastRow)
            ->getNumberFormat()
            ->setFormatCode('"Rp"#,##0.00');
            
        // Set width kolom
        $sheet->getColumnDimension('A')->setWidth(15); // Tanggal
        $sheet->getColumnDimension('B')->setWidth(25); // No. Invoice
        $sheet->getColumnDimension('C')->setWidth(30); // Supplier
        $sheet->getColumnDimension('D')->setWidth(20); // Total
        $sheet->getColumnDimension('E')->setWidth(20); // Status
        
        // Auto size untuk semua kolom
        foreach(range('A','E') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Style untuk total
        if ($lastRow > 3) {
            $totalRow = $lastRow + 1;
            
            // Pindahkan header table ke baris 6
            $sheet->insertNewRowBefore(6, 1);
            $sheet->fromArray([
                'TANGGAL', 'NO. INVOICE', 'SUPPLIER', 'TOTAL', 'STATUS'
            ], null, 'A6');
            
            // Hapus baris header yang lama
            $sheet->removeRow(5, 1);
            
            $sheet->setCellValue('C' . $totalRow, 'TOTAL');
            $sheet->setCellValue('D' . $totalRow, '=SUM(D7:D' . $lastRow . ')');
            
            $sheet->getStyle('C' . $totalRow . ':E' . $totalRow)->applyFromArray([
                'font' => [
                    'bold' => true,
                    'size' => 12
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'F1F8E9']
                ],
                'borders' => [
                    'top' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ]);
            
            $sheet->getStyle('D' . $totalRow)
                ->getNumberFormat()
                ->setFormatCode('"Rp"#,##0.00');
        }
    }

    public function title(): string
    {
        return 'LAPORAN PEMBELIAN';
    }

    public function headings(): array
    {
        $dateRange = 'Periode: ' . $this->startDate->format('d F Y') . ' s/d ' . $this->endDate->format('d F Y');
        $printedBy = 'Dicetak oleh: ' . auth()->user()->name . ' - ' . now()->format('d/m/Y H:i');
        
        return [
            ['DAPURANI'],
            [$this->title()],
            [$dateRange],
            [$printedBy],
            [], // Baris kosong untuk jarak
            [
                'TANGGAL',
                'NO. INVOICE',
                'SUPPLIER',
                'TOTAL',
                'STATUS'
            ]
        ];
    }
}
