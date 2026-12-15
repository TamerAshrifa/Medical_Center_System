<?php

if (!function_exists('hash_otp')) {
    /**
     * Hash an OTP code the way it is stored in the database (HMAC-SHA256 keyed with APP_KEY).
     *
     * @param mixed $code the plain OTP code
     */
    function hash_otp(mixed $code): string
    {
        return hash_hmac('sha256', $code, config('app.key'));
    }
}
