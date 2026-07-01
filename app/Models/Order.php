<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    // Relasi shipping: satu order hanya punya satu shipping
    public function shipping()
    {
        // Ambil shipping terbaru untuk order ini
        return $this->hasOne(Shipping::class)->latestOfMany();
    }

    use HasFactory, SoftDeletes;

    protected $fillable = [
        'customer_id',
        'order_number',
        'status',
        'payment_status',
        'payment_method',
        'shipping_cost',
        'subtotal',
        'discount',
        'total',
        'shipping_name',
        'shipping_phone',
        'shipping_address',
        'shipping_province',
        'shipping_city',
        'shipping_postal_code',
        'notes',
        'customer_verified_at',
        'confirmation_status',
        'confirmation_notes',
        // Cancellation fields
        'cancelled_at',
        'cancellation_reason',
        'cancellation_notes',
        'cancelled_by',
        // Refund fields
        'refund_status',
        'refund_requested_at',
        'refund_processed_at',
        'refund_method',
        'refund_reference',
        'refund_notes',
        'refund_amount'
    ];

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($order) {
            if ($order->isDirty('shipping_cost') || !$order->total) {
                $order->total = $order->subtotal + ($order->shipping_cost ?? 0);
            }
        });
    }

    protected $casts = [
        'total' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'refund_amount' => 'decimal:2',
        'shipping_address' => 'json',
        'billing_address' => 'json',
        'customer_verified_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'refund_requested_at' => 'datetime',
        'refund_processed_at' => 'datetime'
    ];

    /**
     * Order statuses
     */
    // Order Status
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_SHIPPING = 'shipping';
    const STATUS_COMPLETED = 'completed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_RETURN_REQUESTED = 'return_requested';
    const STATUS_RETURN_APPROVED = 'return_approved';
    const STATUS_RETURN_SHIPPING = 'return_shipping';
    const STATUS_RETURN_REJECTED = 'return_rejected';
    const STATUS_REFUNDED = 'refunded';

    // Refund statuses
    const REFUND_STATUS_PENDING = 'pending';
    const REFUND_STATUS_PROCESSING = 'processing';
    const REFUND_STATUS_APPROVED = 'approved';
    const REFUND_STATUS_REJECTED = 'rejected';
    const REFUND_STATUS_COMPLETED = 'completed';

    // Confirmation Status
    const CONFIRMATION_PENDING = 'pending';
    const CONFIRMATION_ACCEPTED = 'accepted';
    const CONFIRMATION_REJECTED = 'rejected';

    /**
     * Order status labels
     */
    const STATUSES = [
        self::STATUS_PENDING => 'Menunggu Pembayaran',
        self::STATUS_PROCESSING => 'Diproses',
        self::STATUS_SHIPPING => 'Dikirim',
        'menunggu_diambil' => 'Menunggu diambil Kurir',
        'menunggu_diambil_kurir' => 'Menunggu diambil Kurir',
        'dikirim' => 'Dikirim',
        'diterima' => 'Diterima',
        self::STATUS_COMPLETED => 'Selesai',
        self::STATUS_CANCELLED => 'Dibatalkan',
        self::STATUS_RETURN_REQUESTED => 'Permintaan Pengembalian',
        self::STATUS_RETURN_APPROVED => 'Pengembalian Disetujui',
        self::STATUS_RETURN_SHIPPING => 'Dalam Proses Pengembalian',
        self::STATUS_RETURN_REJECTED => 'Pengembalian Ditolak',
        self::STATUS_REFUNDED => 'Dana Dikembalikan'
    ];

    /**
     * Payment statuses
     */
    const PAYMENT_PENDING = 'pending';
    const PAYMENT_PAID = 'paid';
    const PAYMENT_FAILED = 'failed';
    const PAYMENT_REFUNDED = 'refunded';

    /**
     * Payment status labels
     */
    const PAYMENT_STATUSES = [
        self::PAYMENT_PENDING => 'Menunggu Pembayaran',
        self::PAYMENT_PAID => 'Sudah Dibayar',
        self::PAYMENT_FAILED => 'Gagal',
        self::PAYMENT_REFUNDED => 'Dana Dikembalikan'
    ];

    /**
     * Payment methods
     */
    const PAYMENT_METHOD_COD = 'cod';
    const PAYMENT_METHOD_BANK_TRANSFER = 'bank_transfer';

    /**
     * Get the user that owns the order
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Get the items for the order
     */
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }



    /**
     * Get the payment proof for the order
     */
    public function paymentProof()
    {
        return $this->hasOne(PaymentProof::class);
    }

    /**
     * Get the review for the order
     */
    public function review()
    {
        return $this->hasOne(Review::class);
    }

    /**
     * Get status badge HTML
     */
    public function getStatusBadgeAttribute()
    {
        $badges = [
            self::STATUS_PENDING => '<span class="badge bg-warning">Menunggu Pembayaran</span>',
            self::STATUS_PROCESSING => '<span class="badge bg-info">Diproses</span>',
            self::STATUS_SHIPPING => '<span class="badge bg-primary">Dikirim</span>',
            'menunggu_diambil' => '<span class="badge bg-primary">Dikirim</span>',
            'dikirim' => '<span class="badge bg-primary">Dikirim</span>',
            'diterima' => '<span class="badge bg-success">Diterima</span>',
            'menunggu_diambil_kurir' => '<span class="badge bg-warning">Menunggu Diambil Kurir</span>',
            self::STATUS_COMPLETED => '<span class="badge bg-success">Selesai</span>',
            self::STATUS_CANCELLED => '<span class="badge bg-danger">Dibatalkan</span>',
            self::STATUS_RETURN_REQUESTED => '<span class="badge bg-warning">Permintaan Pengembalian</span>',
            self::STATUS_RETURN_APPROVED => '<span class="badge bg-success">Pengembalian Disetujui</span>',
            self::STATUS_RETURN_SHIPPING => '<span class="badge bg-primary">Dalam Proses Pengembalian</span>',
            self::STATUS_RETURN_REJECTED => '<span class="badge bg-danger">Pengembalian Ditolak</span>',
            self::STATUS_REFUNDED => '<span class="badge bg-info">Dana Dikembalikan</span>'
        ];

        $badge = $badges[$this->status] ?? '<span class="badge bg-secondary">Status Tidak Diketahui</span>';

        // Tambahkan keterangan tambahan sesuai status
        if ($this->status === self::STATUS_RETURN_REQUESTED) {
            $badge .= '<small class="d-block text-muted mt-1">Menunggu review admin</small>';
        } elseif ($this->status === self::STATUS_RETURN_APPROVED) {
            $badge .= '<small class="d-block text-muted mt-1">Silakan kirim barang kembali</small>';
        } elseif ($this->status === self::STATUS_RETURN_SHIPPING) {
            $badge .= '<small class="d-block text-muted mt-1">Barang dalam proses pengiriman kembali</small>';
        } elseif ($this->status === self::STATUS_REFUNDED) {
            $badge .= '<small class="d-block text-muted mt-1">Proses pengembalian selesai</small>';
        } elseif ($this->status === self::STATUS_RETURN_REJECTED) {
            $badge .= '<small class="d-block text-muted mt-1">' . ($this->confirmation_notes ?: 'Pengembalian ditolak oleh admin') . '</small>';
        }

        return $badge;
    }

    /**
     * Get confirmation status badge HTML
     */
    public function getConfirmationStatusBadgeAttribute()
    {
        // Jika status order adalah pengembalian, tampilkan badge sesuai status pengembalian
        if (in_array($this->status, [
            self::STATUS_RETURN_REQUESTED,
            self::STATUS_RETURN_APPROVED,
            self::STATUS_RETURN_SHIPPING,
            self::STATUS_RETURN_REJECTED,
            self::STATUS_REFUNDED
        ])) {
            $badges = [
                self::STATUS_RETURN_REQUESTED => '<span class="badge bg-warning">Menunggu Review Admin</span>',
                self::STATUS_RETURN_APPROVED => '<span class="badge bg-success">Pengembalian Disetujui</span>',
                self::STATUS_RETURN_SHIPPING => '<span class="badge bg-primary">Dalam Proses Pengembalian</span>',
                self::STATUS_RETURN_REJECTED => '<span class="badge bg-danger">Pengembalian Ditolak</span>',
                self::STATUS_REFUNDED => '<span class="badge bg-info">Dana Dikembalikan</span>'
            ];

            $badge = $badges[$this->status] ?? '<span class="badge bg-secondary">Status Tidak Diketahui</span>';
        } else {
            // Untuk status non-pengembalian, gunakan status konfirmasi biasa
            $badges = [
                self::CONFIRMATION_PENDING => '<span class="badge bg-warning">Menunggu Konfirmasi</span>',
                self::CONFIRMATION_ACCEPTED => '<span class="badge bg-success">Diterima</span>',
                self::CONFIRMATION_REJECTED => '<span class="badge bg-danger">Ditolak</span>'
            ];

            $badge = $badges[$this->confirmation_status] ?? '<span class="badge bg-secondary">Status Tidak Diketahui</span>';
        }

        // Tambahkan catatan jika ada
        if (($this->confirmation_status === self::CONFIRMATION_REJECTED || $this->status === self::STATUS_RETURN_REJECTED) && $this->confirmation_notes) {
            $badge .= '<small class="d-block text-muted mt-1">' . e($this->confirmation_notes) . '</small>';
        }

        // Jika status order selesai (completed), selalu tampilkan badge Diterima
        if ($this->status === self::STATUS_COMPLETED) {
            $badge = '<span class="badge bg-success">Diterima</span>';
        }
        return $badge;
    }

    /**
     * Get payment status badge HTML
     */
    public function getPaymentStatusBadgeAttribute()
    {
        $badges = [
            'pending' => '<span class="badge bg-warning">Menunggu Pembayaran</span>',
            'menunggu_konfirmasi' => '<span class="badge bg-info">Menunggu Konfirmasi</span>',
            'paid' => '<span class="badge bg-success">Lunas</span>',
            'failed' => '<span class="badge bg-danger">Gagal</span>',
            'expired' => '<span class="badge bg-secondary">Kadaluarsa</span>',
            'refunded' => '<span class="badge bg-info">Dana Dikembalikan</span>'
        ];

        return $badges[$this->payment_status] ?? '<span class="badge bg-secondary">Tidak Diketahui</span>';
    }

    /**
     * Get formatted total amount
     */
    public function getTotalAttribute($value)
    {
        return $this->subtotal + ($this->shipping_cost ?? 0);
    }

    public function getFormattedTotalAttribute()
    {
        return 'Rp ' . number_format($this->total, 0, ',', '.');
    }

    /**
     * Get formatted shipping cost
     */
    public function getFormattedShippingCostAttribute()
    {
        return 'Rp ' . number_format($this->shipping_cost, 2, ',', '.');
    }

    /**
     * Get subtotal (sum of all items)
     */
    public function getSubtotalAttribute()
    {
        return $this->items->sum(function ($item) {
            return $item->price * $item->quantity;
        });
    }

    /**
     * Get formatted subtotal
     */
    public function getFormattedSubtotalAttribute()
    {
        return 'Rp ' . number_format($this->subtotal, 0, ',', '.');
    }

    /**
     * Get status color for badge
     */
    public function getStatusColorAttribute()
    {
        $colors = [
            self::STATUS_PENDING => 'warning',
            self::STATUS_PROCESSING => 'info',
            self::STATUS_SHIPPING => 'primary',
            self::STATUS_COMPLETED => 'success',
            self::STATUS_CANCELLED => 'danger',
            self::STATUS_RETURN_REQUESTED => 'warning',
            self::STATUS_RETURN_APPROVED => 'success',
            self::STATUS_RETURN_SHIPPING => 'primary',
            self::STATUS_RETURN_REJECTED => 'danger',
            self::STATUS_REFUNDED => 'info'
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    /**
     * Get payment status color for badge
     */
    public function getPaymentStatusColorAttribute()
    {
        return match($this->payment_status) {
            self::PAYMENT_PENDING => 'warning',
            self::PAYMENT_PAID => 'success',
            self::PAYMENT_FAILED => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Get status label
     */
    public function getStatusLabelAttribute()
    {
        return static::STATUSES[$this->status] ?? ucfirst($this->status);
    }

    /**
     * Get payment status label
     */
    public function getPaymentStatusLabelAttribute()
    {
        $labels = [
            self::PAYMENT_PENDING => 'Menunggu Pembayaran',
            self::PAYMENT_PAID => 'Sudah Dibayar',
            self::PAYMENT_FAILED => 'Gagal'
        ];

        return $labels[$this->payment_status] ?? ucfirst($this->payment_status);
    }
}
