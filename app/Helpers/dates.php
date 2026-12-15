<?php

use Carbon\Carbon;

if (!function_exists('date_ymd')) {
    /**
     * Parse any date/datetime value and format it as "Y-m-d".
     *
     * Shortcut for Carbon::parse($value)->format('Y-m-d').
     */
    function date_ymd(mixed $value = null): string
    {
        return Carbon::parse($value)->format('Y-m-d');
    }
}

if (!function_exists('is_valid_date')) {
    /**
     * Whether $value can be parsed with $format (default "Y-m-d").
     *
     * Same (lenient) check as `DateTime::createFromFormat($format, $value) !== false`.
     */
    function is_valid_date(mixed $value, string $format = 'Y-m-d'): bool
    {
        return DateTime::createFromFormat($format, $value) !== false;
    }
}

if (!function_exists('is_valid_time')) {
    /**
     * Whether $value can be parsed as a time with $format (default "H:i").
     *
     * Same (lenient) check as `DateTime::createFromFormat($format, $value) !== false`.
     */
    function is_valid_time(mixed $value, string $format = 'H:i'): bool
    {
        return DateTime::createFromFormat($format, $value) !== false;
    }
}
