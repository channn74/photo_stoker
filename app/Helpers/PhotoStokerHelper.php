<?php

/**
 * Format rupiah currency
 */
if (!function_exists('format_rupiah')) {
    function format_rupiah($value)
    {
        return 'Rp ' . number_format($value, 0, ',', '.');
    }
}

/**
 * Format date to Indonesian
 */
if (!function_exists('format_date')) {
    function format_date($date)
    {
        $months = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        $parts = explode('-', date('d-m-Y', strtotime($date)));
        $month = $months[$parts[1]];

        return "{$parts[0]} {$month} {$parts[2]}";
    }
}

/**
 * Format relative time
 */
if (!function_exists('format_time_ago')) {
    function format_time_ago($date)
    {
        $time = strtotime($date);
        $diff = time() - $time;

        if ($diff < 60) {
            return 'Baru saja';
        } elseif ($diff < 3600) {
            return round($diff / 60) . ' menit lalu';
        } elseif ($diff < 86400) {
            return round($diff / 3600) . ' jam lalu';
        } elseif ($diff < 2592000) {
            return round($diff / 86400) . ' hari lalu';
        } elseif ($diff < 31104000) {
            return round($diff / 2592000) . ' bulan lalu';
        } else {
            return round($diff / 31104000) . ' tahun lalu';
        }
    }
}

/**
 * Get category badge color
 */
if (!function_exists('get_category_color')) {
    function get_category_color($category)
    {
        $colors = [
            'Landscape' => '#6366f1',
            'Portrait' => '#ec4899',
            'Street' => '#f59e0b',
            'Nature' => '#10b981',
            'Architecture' => '#8b5cf6',
            'Fashion' => '#ec4899',
            'Food' => '#f97316',
            'Travel' => '#06b6d4',
            'Wildlife' => '#84cc16',
            'Product' => '#6366f1',
            'Abstract' => '#a855f7',
            'Other' => '#6b7280',
        ];

        return $colors[$category] ?? '#6366f1';
    }
}

/**
 * Generate random filename
 */
if (!function_exists('generate_filename')) {
    function generate_filename($extension)
    {
        return bin2hex(random_bytes(16)) . '.' . $extension;
    }
}

/**
 * Check if user is logged in
 */
if (!function_exists('is_logged_in')) {
    function is_logged_in()
    {
        return session()->get('logged_in') === true;
    }
}

/**
 * Get current user ID
 */
if (!function_exists('get_user_id')) {
    function get_user_id()
    {
        return session()->get('user_id');
    }
}

/**
 * Get current username
 */
if (!function_exists('get_username')) {
    function get_username()
    {
        return session()->get('username');
    }
}

/**
 * Truncate text
 */
if (!function_exists('truncate_text')) {
    function truncate_text($text, $length = 100)
    {
        if (strlen($text) > $length) {
            return substr($text, 0, $length) . '...';
        }
        return $text;
    }
}

/**
 * Get file extension
 */
if (!function_exists('get_file_extension')) {
    function get_file_extension($filename)
    {
        return strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    }
}

/**
 * Get human readable file size
 */
if (!function_exists('format_file_size')) {
    function format_file_size($bytes)
    {
        $size = ['B', 'KB', 'MB', 'GB', 'TB'];
        for ($i = 0; $i < count($size) - 1; $i++) {
            if ($bytes < 1024) break;
            $bytes /= 1024;
        }
        return round($bytes, 2) . ' ' . $size[$i];
    }
}

/**
 * Generate slug from text
 */
if (!function_exists('generate_slug')) {
    function generate_slug($text)
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9\s-]/', '', $text);
        $text = preg_replace('/[\s-]+/', '-', $text);
        return trim($text, '-');
    }
}
