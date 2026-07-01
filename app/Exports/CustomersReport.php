<?php

namespace App\Exports;

use App\Models\Order;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;
use Carbon\Carbon;

class CustomersReport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        // First get all customers with their order counts and totals
        $customersWithOrders = Order::join('customers', 'orders.customer_id', '=', 'customers.id')
            ->whereBetween('orders.created_at', [
                $this->startDate->copy()->startOfDay(), 
                $this->endDate->copy()->endOfDay()
            ])
            ->where('orders.status', 'completed')
            ->where('orders.payment_status', 'paid')
            ->select(
                'customers.id',
                'customers.name',
                \DB::raw('COUNT(orders.id) as total_orders'),
                \DB::raw('SUM(orders.total) as total_spent')
            )
            ->groupBy('customers.id', 'customers.name')
            ->get()
            ->keyBy('id');
        
        // Get all customers
        $allCustomers = \App\Models\Customer::select('id', 'name')->get();
        
        // Merge the results to include all customers
        $results = $allCustomers->map(function($customer) use ($customersWithOrders) {
            if (isset($customersWithOrders[$customer->id])) {
                return (object)[
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'total_orders' => (int)$customersWithOrders[$customer->id]->total_orders,
                    'total_spent' => (float)$customersWithOrders[$customer->id]->total_spent
                ];
            } else {
                return (object)[
                    'id' => $customer->id,
                    'name' => $customer->name,
                    'total_orders' => 0,
                    'total_spent' => 0.0
                ];
            }
        })->sortByDesc('total_spent')->values();
        
        if ($results->isEmpty()) {
            return collect([
                (object)[
                    'id' => 0,
                    'name' => 'Tidak ada data pelanggan',
                    'total_orders' => 0,
                    'total_spent' => 0.0
                ]
            ]);
        }

        return $results;
    }

    public function map($row): array
    {
        return [
            $row->name,
            (int)$row->total_orders,
            (float)$row->total_spent
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        
        // Style untuk judul DAPURANI
        $sheet->mergeCells('A1:C1');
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
        $sheet->mergeCells('A2:C2');
        $sheet->getStyle('A2')->applyFromArray([
            'font' => [
                'bold' => true,
                'size' => 16,
                'color' => ['rgb' => '000000']
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
            ]
        ]);
        
        // Style untuk header tabel
        $sheet->getStyle('A5:C5')->applyFromArray([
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
                'vertical' => Alignment::VERTICAL_CENTER,
                'wrapText' => true
            ],
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => '000000']
                ]
            ]
        ]);
        
        // Style untuk isi tabel
        if ($lastRow > 5) {
            // Apply borders and alignment to all cells
            $sheet->getStyle('A6:C' . $lastRow)->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => 'DDDDDD']
                    ]
                ],
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true
                ]
            ]);
            
            // Left align first column
            $sheet->getStyle('A6:A' . $lastRow)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_LEFT);
                
            // Right align numeric columns
            $sheet->getStyle('B6:C' . $lastRow)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                
            // Format angka untuk kolom jumlah pesanan
            $sheet->getStyle('B6:B' . $lastRow)
                ->getNumberFormat()
                ->setFormatCode('#,##0');
                
            // Format angka untuk kolom total pembelian
            $sheet->getStyle('C6:C' . $lastRow)
                ->getNumberFormat()
                ->setFormatCode('_("Rp"* #,##0_);_("Rp"* \(#,##0\);_("Rp"* "-"??_);_(@_)');
                
            // Set column widths
            $sheet->getColumnDimension('A')->setWidth(40); // Nama Pelanggan
            $sheet->getColumnDimension('B')->setWidth(20); // Jumlah Pesanan
            $sheet->getColumnDimension('C')->setWidth(25); // Total Pembelian
        }
        
        // Auto size columns if needed
        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('B')->setAutoSize(false);
        $sheet->getColumnDimension('C')->setAutoSize(false);
        
        // Style untuk total
        if ($lastRow > 5) {
            $totalRow = $lastRow + 1;
            
            // Add totals row with formulas
            $sheet->setCellValue('A' . $totalRow, 'TOTAL');
            $sheet->mergeCells('A' . $totalRow . ':A' . $totalRow);
            
            // Set formulas for each column
            $sheet->setCellValue('B' . $totalRow, '=SUM(B6:B' . $lastRow . ')'); // Total Pesanan
            $sheet->setCellValue('C' . $totalRow, '=SUM(C6:C' . $lastRow . ')'); // Total Pembelian
            
            // Style the totals row
            $sheet->getStyle('A' . $totalRow . ':C' . $totalRow)->applyFromArray([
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
            
            // Format the total row cells
            $sheet->getStyle('B' . $totalRow)
                ->getNumberFormat()
                ->setFormatCode('#,##0');
                
            $sheet->getStyle('C' . $totalRow)
                ->getNumberFormat()
                ->setFormatCode('_("Rp"* #,##0_);_("Rp"* \(#,##0\);_("Rp"* "-"??_);_(@_)');
                
            // Add empty row after totals
            $sheet->mergeCells('A' . ($totalRow + 1) . ':C' . ($totalRow + 1));
            $sheet->setCellValue('A' . ($totalRow + 1), '');
        }
    }

    public function title(): string
    {
        return 'LAPORAN PELANGGAN';
    }

    public function headings(): array
    {
        $dateRange = 'Periode: ' . $this->startDate->format('d F Y') . ' s/d ' . $this->endDate->format('d F Y');
        $printedBy = 'Dicetak oleh: ' . (auth()->check() ? auth()->user()->name : 'System') . ' - ' . now()->format('d/m/Y H:i');
        
        return [
            ['DAPURANI'],
            ['LAPORAN PELANGGAN'],
            [$dateRange],
            [$printedBy],
            [], // Empty row for spacing
            [
                'NAMA PELANGGAN',
                'JUMLAH PESANAN',
                'TOTAL PEMBELIAN (Rp)'
            ]
        ];
    }
}
