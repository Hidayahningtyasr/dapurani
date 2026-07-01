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
use Carbon\Carbon;

class FinancialReport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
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
        return Order::with(['customer', 'items'])
            ->where('payment_status', 'paid')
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
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function map($order): array
    {
        return [
            Carbon::parse($order->created_at)->locale('id')->isoFormat('DD MMMM YYYY'),
            $order->order_number,
            $order->customer ? $order->customer->name : 'Tidak ada data pelanggan',
            $order->items->sum('quantity'),
            'Rp ' . number_format($order->total, 0, ',', '.'),
            ucfirst($order->payment_status),
            ucfirst($order->status)
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:G1');
        $sheet->mergeCells('A' . ($sheet->getHighestRow() + 1) . ':E' . ($sheet->getHighestRow() + 1));
        
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ],
            2 => ['font' => ['bold' => true]],
            'A' => ['width' => 20],  // Tanggal
            'B' => ['width' => 20],  // No. Pesanan
            'C' => ['width' => 30],  // Pelanggan
            'D' => ['width' => 15],  // Jumlah
            'E' => ['width' => 20],  // Total
            'F' => ['width' => 15],  // Status Pembayaran
            'G' => ['width' => 15],  // Status Pesanan
            $sheet->getHighestRow() => [
                'font' => ['bold' => true],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT]
            ],
            'A' . $sheet->getHighestRow() . ':G' . $sheet->getHighestRow() => [
                'font' => ['bold' => true],
                'borders' => [
                    'top' => ['borderStyle' => 'thin'],
                ]
            ]
        ];
    }

    public function title(): string
    {
        return 'Laporan Keuangan';
    }

    public function headings(): array
    {
        return [
            [$this->title()],
            [
                'Tanggal',
                'No. Pesanan',
                'Pelanggan',
                'Jumlah',
                'Total',
                'Status Pembayaran',
                'Status Pesanan'
            ]
        ];
    }
}
