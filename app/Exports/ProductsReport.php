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
use Carbon\Carbon;

class ProductsReport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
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
        $startDate = $this->startDate->startOfDay();
        $endDate = $this->endDate->endOfDay();
        
        // Get all products with their sales data
        $results = \DB::table('products')
            ->leftJoin('order_items', 'products.id', '=', 'order_items.product_id')
            ->leftJoin('orders', function($join) use ($startDate, $endDate) {
                $join->on('order_items.order_id', '=', 'orders.id')
                    ->whereBetween('orders.created_at', [$startDate, $endDate])
                    ->where('orders.status', 'completed')
                    ->where('orders.payment_status', 'paid')
                    ->whereNull('orders.deleted_at');
            })
            ->select(
                'products.id',
                'products.name',
                'products.stock as current_stock',
                \DB::raw('COALESCE(SUM(order_items.quantity), 0) as total_quantity_sold'),
                \DB::raw('COALESCE(SUM(order_items.quantity * order_items.price), 0) as total_sales')
            )
            ->groupBy('products.id', 'products.name', 'products.stock')
            ->orderBy('total_quantity_sold', 'desc')
            ->get()
            ->map(function ($item) {
                return (object)[
                    'id' => $item->id,
                    'name' => $item->name,
                    'current_stock' => $item->current_stock,
                    'total_quantity_sold' => (int)$item->total_quantity_sold,
                    'total_sales' => (float)$item->total_sales
                ];
            });
            
        // Log the results for debugging
        \Log::info('Product report data:', [
            'date_range' => $startDate->format('Y-m-d H:i:s') . ' to ' . $endDate->format('Y-m-d H:i:s'),
            'total_products' => $results->count(),
            'products_with_sales' => $results->where('total_quantity_sold', '>', 0)->count(),
            'sample_data' => $results->take(3)->toArray()
        ]);
            
        if ($results->isEmpty()) {
            return collect([
                (object)[
                    'id' => 0,
                    'name' => 'Tidak ada data produk',
                    'current_stock' => 0,
                    'total_quantity_sold' => 0,
                    'total_sales' => 0
                ]
            ]);
        }

        return $results;
    }

    public function map($row): array
    {
        return [
            $row->name,
            (int)$row->current_stock,
            (int)$row->total_quantity_sold,
            (float)$row->total_sales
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
        $sheet->getStyle('A5:D5')->applyFromArray([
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
            $sheet->getStyle('A6:D' . $lastRow)->applyFromArray([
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
            
            // Right align numeric columns
            $sheet->getStyle('B6:D' . $lastRow)->getAlignment()
                ->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                
            // Format angka untuk kolom stok dan jumlah terjual
            $sheet->getStyle('B6:C' . $lastRow)
                ->getNumberFormat()
                ->setFormatCode('#,##0');
                
            // Format angka untuk kolom total penjualan
            $sheet->getStyle('D6:D' . $lastRow)
                ->getNumberFormat()
                ->setFormatCode('_("Rp"* #,##0_);_("Rp"* \(#,##0\);_("Rp"* "-"??_);_(@_)');
                
            // Set column widths
            $sheet->getColumnDimension('A')->setWidth(40); // Nama Produk
            $sheet->getColumnDimension('B')->setWidth(15); // Stok Saat Ini
            $sheet->getColumnDimension('C')->setWidth(15); // Jumlah Terjual
            $sheet->getColumnDimension('D')->setWidth(20); // Total Penjualan
        }
        
        // Auto size columns if needed
        $sheet->getColumnDimension('A')->setAutoSize(true);
        $sheet->getColumnDimension('B')->setAutoSize(false);
        $sheet->getColumnDimension('C')->setAutoSize(false);
        $sheet->getColumnDimension('D')->setAutoSize(false);
        
        // Style untuk total
        if ($lastRow > 5) {
            $totalRow = $lastRow + 1;
            
            // Add totals row with formulas
            $sheet->setCellValue('A' . $totalRow, 'TOTAL');
            $sheet->mergeCells('A' . $totalRow . ':A' . $totalRow);
            
            // Set formulas for each column
            $sheet->setCellValue('B' . $totalRow, '=SUM(B6:B' . $lastRow . ')'); // Total Stock
            $sheet->setCellValue('C' . $totalRow, '=SUM(C6:C' . $lastRow . ')'); // Total Quantity Sold
            $sheet->setCellValue('D' . $totalRow, '=SUM(D6:D' . $lastRow . ')'); // Total Sales
            
            // Style the totals row
            $sheet->getStyle('A' . $totalRow . ':D' . $totalRow)->applyFromArray([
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
            $sheet->getStyle('B' . $totalRow . ':C' . $totalRow)
                ->getNumberFormat()
                ->setFormatCode('#,##0');
                
            $sheet->getStyle('D' . $totalRow)
                ->getNumberFormat()
                ->setFormatCode('_("Rp"* #,##0_);_("Rp"* \(#,##0\);_("Rp"* "-"??_);_(@_)');
                
            // Add empty row after totals
            $sheet->mergeCells('A' . ($totalRow + 1) . ':D' . ($totalRow + 1));
            $sheet->setCellValue('A' . ($totalRow + 1), '');
        }
    }

    public function title(): string
    {
        return 'LAPORAN PRODUK TERLARIS';
    }

    public function headings(): array
    {
        $dateRange = 'Periode: ' . $this->startDate->format('d F Y') . ' s/d ' . $this->endDate->format('d F Y');
        $printedBy = 'Dicetak oleh: ' . (auth()->check() ? auth()->user()->name : 'System') . ' - ' . now()->format('d/m/Y H:i');
        
        return [
            ['DAPURANI'],
            ['LAPORAN PRODUK'],
            [$dateRange],
            [$printedBy],
            [], // Empty row for spacing
            [
                'NAMA PRODUK',
                'STOK SAAT INI',
                'JUMLAH TERJUAL',
                'TOTAL PENJUALAN (Rp)'
            ]
        ];
    }
}
