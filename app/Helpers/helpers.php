<?php

use Carbon\Carbon;

if (!function_exists('parseIndonesianDate')) {
    function parseIndonesianDate($dateString) {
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
                return Carbon::parse($dateString);
            }
            
            // Replace Indonesian month names with English ones
            $englishDate = str_replace(
                array_keys($indonesianMonths),
                array_values($indonesianMonths),
                $dateString
            );
            
            return Carbon::parse($englishDate);
        } catch (\Exception $e) {
            \Log::error('Failed to parse date: ' . $dateString, ['error' => $e->getMessage()]);
            return null;
        }
    }
}
