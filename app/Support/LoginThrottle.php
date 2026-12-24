<?php

namespace App\Support;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

/**
 * Kunci limiter "login" mengikuti cara ThrottleRequests membangun kunci named limiter
 * (md5(namaLimiter . kunciLimit)), agar attempt berhasil bisa dihapus dari counter.
 */
class LoginThrottle
{
    public const LIMITER = 'login';

    public const MAX_PER_EMAIL_AND_IP = 5;

    public const MAX_PER_IP = 10;

    public const DECAY_MINUTES = 1;

    public static function keyByEmailAndIp(Request $request): string
    {
        return md5(self::LIMITER.Str::lower((string) $request->input('email')).'|'.$request->ip());
    }

    public static function keyByIp(Request $request): string
    {
        return md5(self::LIMITER.$request->ip());
    }

    public static function clear(Request $request): void
    {
        RateLimiter::clear(self::keyByEmailAndIp($request));
        RateLimiter::clear(self::keyByIp($request));
    }
}
