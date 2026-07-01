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
use PhpOffice\PhpSpreadsheet\Style\Color;
use Carbon\Carbon;

class SalesReport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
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
        $this->orders = Order::with(['customer', 'items'])
            ->whereBetween('created_at', [$this->startDate->startOfDay(), $this->endDate->endOfDay()])
            ->select([
                'id',
                'order_number',
                'customer_id',
                'created_at',
                'total',
                'status',
                'payment_status'
            ])
            ->with('customer')
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function($order) {
                return [
                    'order_number' => $order->order_number,
                    'date' => $order->created_at,
                    'customer_name' => $order->customer ? $order->customer->name : 'Tidak ada data pelanggan',
                    'items_count' => $order->items->sum('quantity'),
                    'total' => $order->total,
                    'status' => $order->status,
                    'payment_status' => $order->payment_status
                ];
            });
            
        return $this->orders;
    }

    public function map($order): array
    {
        return [
            Carbon::parse($order['date'])->format('d/m/Y'),
            $order['order_number'],
            $order['customer_name'],
            $order['items_count'],
            'Rp ' . number_format($order['total'], 0, ',', '.'),
            $this->getStatusBadge($order['payment_status']),
            $this->getStatusBadge($order['status'])
        ];
    }

    protected function getStatusBadge($status)
    {
        $statuses = [
            'pending' => ['text' => 'Menunggu Pembayaran', 'color' => 'warning'],
            'paid' => ['text' => 'Lunas', 'color' => 'success'],
            'processing' => ['text' => 'Diproses', 'color' => 'info'],
            'completed' => ['text' => 'Selesai', 'color' => 'success'],
            'cancelled' => ['text' => 'Dibatalkan', 'color' => 'danger'],
            'shipped' => ['text' => 'Dikirim', 'color' => 'primary'],
        ];

        $statusInfo = $statuses[$status] ?? ['text' => ucfirst($status), 'color' => 'secondary'];
        return $statusInfo['text'];
    }

    public function styles(Worksheet $sheet)
    {
        $lastRow = $sheet->getHighestRow();
        
        // Style untuk judul DAPURANI
        $sheet->mergeCells('A1:F1');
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
        $sheet->mergeCells('A2:F2');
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
        $sheet->mergeCells('A3:F3');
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
        $sheet->mergeCells('A4:F4');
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
        $sheet->getStyle('A6:G6')->applyFromArray([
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
        $sheet->getStyle('A7:G' . $lastRow)->applyFromArray([
            'borders' => [
                'allBorders' => [
                    'borderStyle' => Border::BORDER_THIN,
                    'color' => ['rgb' => 'DDDDDD']
                ]
            ]
        ]);
        
        // Format angka untuk kolom total
        $sheet->getStyle('E7:E' . $lastRow)
            ->getNumberFormat()
            ->setFormatCode('"Rp"#,##0.00');
            
        // Set width kolom
        $sheet->getColumnDimension('A')->setWidth(15); // Tanggal
        $sheet->getColumnDimension('B')->setWidth(20); // Kode Transaksi
        $sheet->getColumnDimension('C')->setWidth(30); // Nama Pelanggan
        $sheet->getColumnDimension('D')->setWidth(15); // Jumlah Item
        $sheet->getColumnDimension('E')->setWidth(20); // Total
        $sheet->getColumnDimension('F')->setWidth(20); // Status Pembayaran
        $sheet->getColumnDimension('G')->setWidth(20); // Status Pesanan
        
        // Auto size untuk semua kolom
        foreach(range('A','G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        // Add total row at the bottom
        if ($lastRow > 6) { // Make sure we have data rows
            $totalRow = $lastRow + 1;
            
            // Set total label and values
            $sheet->setCellValue('D' . $totalRow, $this->orders->sum('items_count'));
            $sheet->setCellValue('E' . $totalRow, 'Total:');
            $sheet->setCellValue('F' . $totalRow, $this->orders->sum('total'));
            
            // Format the total amount
            $sheet->getStyle('F' . $totalRow)->getNumberFormat()->setFormatCode('"Rp"#,##0');
            $sheet->setCellValue('E' . $totalRow, 'Total:'); // Reset the label after number format
            
            // Style for total row
            $sheet->getStyle('A' . $totalRow . ':G' . $totalRow)->applyFromArray([
                'font' => [
                    'bold' => true,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => 'f8f9fc']
                ]
            ]);
            
            // Add top border for total row
            $sheet->getStyle('A' . $totalRow . ':G' . $totalRow)->applyFromArray([
                'borders' => [
                    'top' => [
                        'borderStyle' => Border::BORDER_DOUBLE,
                        'color' => ['rgb' => '000000']
                    ]
                ]
            ]);
        }
    }

    public function title(): string
    {
        return 'LAPORAN PENJUALAN';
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
                'KODE TRANSAKSI',
                'NAMA PELANGGAN',
                'JUMLAH ITEM',
                'TOTAL',
                'STATUS PEMBAYARAN',
                'STATUS PESANAN'
            ]
        ];
    }
}
