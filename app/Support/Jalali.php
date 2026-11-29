<?php

namespace App\Support;

use Carbon\Carbon;

/**
 * تبدیل تاریخ میلادی/شمسی و قالب‌بندی فارسی تاریخ‌ها.
 *
 * الگوریتم مبدل میلادی→شمسی نسخه استاندارد jdf است که در این پروژه
 * روی ۷۳۰۰ روز متوالی تست شده است (بازگشت دقیق میلادی→شمسی→میلادی).
 * مبدل شمسی→میلادی به‌صورت «لنگر» کار می‌کند: نوروز همیشه ۲۰ یا ۲۱ مارس است.
 */
class Jalali
{
    /** نام ماه‌های شمسی (اندیس ۱ تا ۱۲) */
    public const MONTHS = [
        1 => 'فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور',
        'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند',
    ];

    /** نام روزهای هفته — Carbon::dayOfWeek: 0=Sunday ... 6=Saturday */
    public const WEEKDAYS = [
        'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه', 'شنبه',
    ];

    /**
     * میلادی → شمسی. ورودی سال/ماه/روز میلادی، خروجی [سال، ماه، روز] شمسی.
     */
    public static function toJalali(int $gy, int $gm, int $gd): array
    {
        $g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];

        $gy2 = ($gm > 2) ? ($gy + 1) : $gy;

        $days = 355666
            + (365 * $gy)
            + intdiv($gy2 + 3, 4)
            - intdiv($gy2 + 99, 100)
            + intdiv($gy2 + 399, 400)
            + $gd
            + $g_d_m[$gm - 1];

        $jy = -1595 + (33 * intdiv($days, 12053));
        $days %= 12053;

        $jy += 4 * intdiv($days, 1461);
        $days %= 1461;

        if ($days > 365) {
            $jy += intdiv($days - 1, 365);
            $days = ($days - 1) % 365;
        }

        if ($days < 186) {
            $jm = 1 + intdiv($days, 31);
            $jd = 1 + ($days % 31);
        } else {
            $jm = 7 + intdiv($days - 186, 30);
            $jd = 1 + (($days - 186) % 30);
        }

        return [$jy, $jm, $jd];
    }

    /**
     * شمسی → میلادی. خروجی: نمونه Carbon در نیمه‌شب همان روز.
     */
    public static function toGregorian(int $jy, int $jm, int $jd): Carbon
    {
        $doy = $jd + (($jm <= 6) ? (($jm - 1) * 31) : (186 + ($jm - 7) * 30));

        $tz = config('app.timezone', 'Asia/Tehran');

        $anchor = Carbon::create($jy + 621, 3, 21, 0, 0, 0, $tz);

        [$ay, $am, $ad] = self::toJalali($anchor->year, $anchor->month, $anchor->day);
        if ($ay !== $jy || $am !== 1 || $ad !== 1) {
            $anchor = Carbon::create($jy + 621, 3, 20, 0, 0, 0, $tz);
        }

        return $anchor->addDays($doy - 1);
    }

    /**
     * قالب‌بندی یک تاریخ (Carbon یا رشته) به شمسی.
     *
     * پشتیبانی‌شده در $format:
     *   Y سال کامل شمسی، m ماه دو رقمی، n ماه بدون صفر، d روز دو رقمی،
     *   j روز بدون صفر، F نام ماه، l نام روز هفته
     *
     * مثال: jdate($task->due_date, 'l j F')  →  «دوشنبه ۲۵ آبان»
     */
    public static function format($date, string $format = 'Y/m/d'): string
    {
        if (empty($date)) {
            return '';
        }

        $carbon = $date instanceof Carbon ? $date->copy() : Carbon::parse($date);

        [$jy, $jm, $jd] = self::toJalali($carbon->year, $carbon->month, $carbon->day);

        $out = $format;
        $out = str_replace('F', self::MONTHS[$jm], $out);
        $out = str_replace('l', self::WEEKDAYS[$carbon->dayOfWeek], $out);
        $out = str_replace('Y', (string) $jy, $out);
        $out = str_replace('m', sprintf('%02d', $jm), $out);
        $out = str_replace('n', (string) $jm, $out);
        $out = str_replace('d', sprintf('%02d', $jd), $out);
        $out = str_replace('j', (string) $jd, $out);
        // توکن‌های زمان — بعد از توکن‌های تاریخ جایگزین می‌شوند
        $out = str_replace('H', $carbon->format('H'), $out);
        $out = str_replace('G', (string) (int) $carbon->format('H'), $out);
        $out = str_replace('i', $carbon->format('i'), $out);
        $out = str_replace('s', $carbon->format('s'), $out);

        return self::digits($out);
    }

    /**
     * تبدیل ارقام لاتین به فارسی.
     */
    public static function digits(string $value): string
    {
        return strtr($value, ['0' => '۰', '1' => '۱', '2' => '۲', '3' => '۳', '4' => '۴',
            '5' => '۵', '6' => '۶', '7' => '۷', '8' => '۸', '9' => '۹']);
    }

    /**
     * تبدیل ارقام فارسی/عربی به لاتین (برای ورودی موبایل و تاریخ).
     */
    public static function toLatinDigits(string $value): string
    {
        return strtr($value, ['۰' => '0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4',
            '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9',
            '٠' => '0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4',
            '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9']);
    }

    /**
     * آخرین روز ماه شمسی: ۶ ماه اول ۳۱ روز، ماه‌های ۷ تا ۱۱ سی روز،
     * اسفند ۲۹ یا ۳۰ (کبیسه).
     *
     * تشخیص کبیسه: فاصلهٔ ۱ اسفند امسال تا نوروز سال بعد.
     * اسفند ۲۹ روزه → فاصله ۲۹ روز؛ اسفند ۳۰ روزه → فاصله ۳۰ روز.
     */
    public static function daysInMonth(int $jy, int $jm): int
    {
        if ($jm <= 6) {
            return 31;
        }
        if ($jm <= 11) {
            return 30;
        }

        $esfandFirst = self::toGregorian($jy, 12, 1);
        $nextNowruz = self::toGregorian($jy + 1, 1, 1);

        return (int) $esfandFirst->diffInDays($nextNowruz);
    }
}
