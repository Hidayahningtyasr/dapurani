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
use Carbon\CarbonInterface;

class ShippingReport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithTitle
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
        return Order::with(['shipping'])
            ->whereBetween('created_at', [$this->startDate->startOfDay(), $this->endDate->endOfDay()])
            ->where('shipping_method', '!=', 'pickup')
            ->whereIn('status', ['shipped', 'completed', 'processing'])
            ->select([
                'id',
                'order_number',
                'created_at',
                'updated_at',
                'shipping_method',
                'shipping_cost',
                'status',
                'shipping_address'
            ])
            ->orderBy('created_at', 'desc')
            ->get();
    }

public function map($order): array
    {
        // Parse the shipping address from the JSON string
        $shippingAddress = json_decode($order->shipping_address, true);
        $destination = 'Tidak ada alamat pengiriman';
        
        if ($shippingAddress) {
            $parts = [];
            if (!empty($shippingAddress['city'])) $parts[] = $shippingAddress['city'];
            if (!empty($shippingAddress['province'])) $parts[] = $shippingAddress['province'];
            $destination = implode(', ', $parts) ?: 'Alamat tidak lengkap';
        }

        return [
            Carbon::parse($order->created_at)->locale('id')->isoFormat('DD MMMM YYYY'),
            $order->order_number,
            $order->shipping ? $order->shipping->courier : 'Tidak ada data kurir',
            $order->shipping ? $order->shipping->service : 'Tidak ada data layanan',
            $destination,
            $order->shipping ? $order->shipping->tracking_number : 'Tidak ada nomor resi',
            'Rp ' . number_format($order->shipping_cost, 0, ',,', '.'),
            ucfirst($order->status)
        ];
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->mergeCells('A1:H1');
        
        return [
            1 => [
                'font' => ['bold' => true, 'size' => 14],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
            ],
            2 => ['font' => ['bold' => true]],
            'A' => ['width' => 20],  // Tanggal
            'B' => ['width' => 20],  // No. Pesanan
            'C' => ['width' => 15],  // Kurir
            'D' => ['width' => 25],  // Layanan
            'E' => ['width' => 30],  // Tujuan
            'F' => ['width' => 20],  // No. Resi
            'G' => ['width' => 20],  // Ongkos Kirim
            'H' => ['width' => 15],  // Status
        ];
    }

    public function title(): string
    {
        return 'Laporan Pengiriman';
    }

    public function headings(): array
    {
        return [
            [$this->title()],
            [
                'Tanggal',
                'No. Pesanan',
                'Kurir',
                'Layanan',
                'Tujuan',
                'No. Resi',
                'Ongkos Kirim',
                'Status'
            ]
        ];
    }
}
