<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

if (!function_exists('format_rupiah')) {
    /**
     * Format number to Rupiah currency
     *
     * @param  float  $amount
     * @param  bool  $withSymbol
     * @return string
     */
    function format_rupiah($amount, $withSymbol = true)
    {
        $formatted = number_format($amount, 0, ',', '.');
        return $withSymbol ? 'Rp ' . $formatted : $formatted;
    }
}

if (!function_exists('get_user_roles')) {
    /**
     * Get available user roles
     *
     * @return array
     */
    function get_user_roles()
    {
        return [
            'admin' => 'Administrator',
            'pemilik' => 'Pemilik',
            'kasir' => 'Kasir',
            'gudang' => 'Staf Gudang',
        ];
    }
}

if (!function_exists('get_order_statuses')) {
    /**
     * Get available order statuses
     *
     * @return array
     */
    function get_order_statuses()
    {
        return [
            'pending' => 'Menunggu Pembayaran',
            'processing' => 'Diproses',
            'shipped' => 'Dikirim',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'refunded' => 'Dikembalikan',
        ];
    }
}

if (!function_exists('get_payment_statuses')) {
    /**
     * Get available payment statuses
     *
     * @return array
     */
    function get_payment_statuses()
    {
        return [
            'pending' => 'Menunggu Pembayaran',
            'paid' => 'Dibayar',
            'failed' => 'Gagal',
            'expired' => 'Kadaluarsa',
            'refunded' => 'Dikembalikan',
        ];
    }
}

if (!function_exists('get_stock_status')) {
    /**
     * Get stock status based on quantity
     *
     * @param  int  $quantity
     * @return string
     */
    function get_stock_status($quantity)
    {
        if ($quantity <= 0) {
            return 'out_of_stock';
        } elseif ($quantity <= 10) {
            return 'low_stock';
        } else {
            return 'in_stock';
        }
    }
}

if (!function_exists('get_stock_status_label')) {
    /**
     * Get stock status label with badge
     *
     * @param  string  $status
     * @return string
     */
    function get_stock_status_label($status)
    {
        $labels = [
            'in_stock' => '<span class="badge bg-success">Tersedia</span>',
            'low_stock' => '<span class="badge bg-warning">Hampir Habis</span>',
            'out_of_stock' => '<span class="badge bg-danger">Habis</span>',
        ];

        return $labels[$status] ?? '<span class="badge bg-secondary">Tidak Diketahui</span>';
    }
}

if (!function_exists('get_notification_count')) {
    /**
     * Get unread notification count for current user
     *
     * @return int
     */
    function get_notification_count()
    {
        if (Auth::check()) {
            return Auth::user()->unreadNotifications()->count();
        }
        
        return 0;
    }
}

if (!function_exists('truncate_text')) {
    /**
     * Truncate text to specified length
     *
     * @param  string  $text
     * @param  int  $length
     * @param  string  $end
     * @return string
     */
    function truncate_text($text, $length = 100, $end = '...')
    {
        return Str::limit(strip_tags($text), $length, $end);
    }
}

if (!function_exists('generate_reference')) {
    /**
     * Generate unique reference number
     *
     * @param  string  $prefix
     * @return string
     */
    function generate_reference($prefix = 'REF')
    {
        return $prefix . '-' . date('Ymd') . '-' . strtoupper(Str::random(6));
    }
}

if (!function_exists('get_gravatar')) {
    /**
     * Get Gravatar URL for a given email address
     *
     * @param  string  $email
     * @param  int  $size
     * @return string
     */
    function get_gravatar($email, $size = 80)
    {
        $hash = md5(strtolower(trim($email)));
        return "https://www.gravatar.com/avatar/{$hash}?s={$size}&d=mp";
    }
}

if (!function_exists('is_active_route')) {
    /**
     * Check if the current route matches any of the given patterns
     *
     * @param  array|string  $patterns
     * @return bool
     */
    function is_active_route($patterns)
    {
        if (!is_array($patterns)) {
            $patterns = [$patterns];
        }

        $currentRoute = request()->route()->getName();
        
        if (empty($currentRoute)) {
            return false;
        }
        
        foreach ($patterns as $pattern) {
            if (str_is($pattern, $currentRoute)) {
                return true;
            }
        }
        
        return false;
    }
}

if (!function_exists('parseIndonesianDate')) {
    /**
     * Parse Indonesian date string to Carbon instance
     *
     * @param  string  $dateString
     * @return \Carbon\Carbon|null
     */
    function parseIndonesianDate($dateString)
    {
        if (empty($dateString)) {
            return null;
        }

        $indonesianMonths = [
            'Januari' => 'January',
            'Februari' => 'February',
            'Maret' => 'March',
            'April' => 'April',
            'Mei' => 'May',
            'Juni' => 'June',
            'Juli' => 'July',
            'Agustus' => 'August',
            'September' => 'September',
            'Oktober' => 'October',
            'November' => 'November',
            'Desember' => 'December',
        ];
        
        try {
            // If the date is already in Y-m-d format, return it as Carbon instance
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateString)) {
                return \Carbon\Carbon::parse($dateString);
            }
            
            // Replace Indonesian month names with English ones
            $englishDate = str_replace(
                array_keys($indonesianMonths),
                array_values($indonesianMonths),
                $dateString
            );
            
            return \Carbon\Carbon::parse($englishDate);
        } catch (\Exception $e) {
            \Log::error('Failed to parse date: ' . $dateString, ['error' => $e->getMessage()]);
            return null;
        }
    }
}
