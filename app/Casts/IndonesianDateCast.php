<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Carbon\Carbon;

class IndonesianDateCast implements CastsAttributes
{
    /**
     * Cast the given value.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array  $attributes
     * @return mixed
     */
    public function get($model, string $key, $value, array $attributes)
    {
        if (is_null($value)) {
            return null;
        }
        
        try {
            // If the value is already a Carbon instance, format it directly
            if ($value instanceof \Carbon\Carbon) {
                return $value->format('d F Y');
            }
            
            // If it's already in Y-m-d format, parse and format it
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
                return Carbon::parse($value)->format('d F Y');
            }
            
            // Try to parse as is (should be in Y-m-d format from the database)
            return Carbon::parse($value)->format('d F Y');
        } catch (\Exception $e) {
            \Log::error('Error formatting date in IndonesianDateCast: ' . $e->getMessage(), [
                'value' => $value,
                'key' => $key,
                'model' => get_class($model)
            ]);
            return $value; // Return the original value if parsing fails
        }
    }

    /**
     * Prepare the given value for storage.
     *
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @param  string  $key
     * @param  mixed  $value
     * @param  array  $attributes
     * @return mixed
     */
    public function set($model, string $key, $value, array $attributes)
    {
        if (empty($value)) {
            return null;
        }

        // If the value is already a Carbon instance, format it
        if ($value instanceof \Carbon\Carbon) {
            return $value->format('Y-m-d');
        }

        // If the value is already a valid date string in database format, return as is
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $value)) {
            return $value;
        }

        // Handle Indonesian date format (e.g., "26 Agustus 2025")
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
            // First try to parse as is (might be in English)
            try {
                return Carbon::parse($value)->format('Y-m-d');
            } catch (\Exception $e) {
                // If that fails, try replacing Indonesian month names
                $dateString = str_replace(
                    array_keys($indonesianMonths),
                    array_values($indonesianMonths),
                    $value
                );
                return Carbon::parse($dateString)->format('Y-m-d');
            }
        } catch (\Exception $e) {
            \Log::error('Error parsing date in IndonesianDateCast: ' . $e->getMessage(), [
                'value' => $value,
                'key' => $key,
                'model' => get_class($model)
            ]);
            return null;
        }
    }
}
