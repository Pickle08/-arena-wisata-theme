<?php
/**
 * Small shared helpers.
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Format a Y-m-d date as "12 September 2026" (Indonesian month names),
 * independent of the site locale.
 */
function arena_date_id($ymd)
{
    static $months = array(
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember',
    );

    $ts = strtotime($ymd);
    if (!$ts) {
        return '';
    }

    return gmdate('j', $ts) . ' ' . $months[(int) gmdate('n', $ts)] . ' ' . gmdate('Y', $ts);
}