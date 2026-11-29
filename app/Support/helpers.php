<?php

/*
|--------------------------------------------------------------------------
| توابع کمکی سراسری
|--------------------------------------------------------------------------
|
| این فایل از طریق composer.json (بخش autoload.files) در همه‌جا لود می‌شود.
| توابع مربوط به تاریخ شمسی و قالب‌بندی فارسی اینجاست.
*/

use App\Support\Jalali;
use Carbon\Carbon;

if (! function_exists('jdate')) {
    /**
     * قالب‌بندی تاریخ به شمسی با ارقام فارسی.
     * مثال: jdate($task->due_date) → «۱۴۰۵/۰۸/۲۵»
     *       jdate($x, 'l j F')     → «دوشنبه ۲۵ آبان»
     */
    function jdate($date = null, string $format = 'Y/m/d'): string
    {
        if (empty($date)) {
            return '';
        }

        return Jalali::format($date, $format);
    }
}

if (! function_exists('fa_num')) {
    /**
     * تبدیل ارقام لاتین یک رشته/عدد به فارسی.
     */
    function fa_num($value): string
    {
        return Jalali::digits((string) $value);
    }
}

if (! function_exists('jago')) {
    /**
     * تاریخ شمسی امروز به صورت آرایه [سال، ماه، روز].
     */
    function jago(): array
    {
        $now = Carbon::now(config('app.timezone'));

        return Jalali::toJalali($now->year, $now->month, $now->day);
    }
}

if (! function_exists('jalali_input')) {
    /**
     * تبدیل ورودی شمسی کاربر (مثل ۱۴۰۵/۰۸/۲۵) به تاریخ میلادی Carbon.
     * اگر ورودی نامعتبر باشد null برمی‌گرداند.
     */
    function jalali_input(?string $value): ?Carbon
    {
        if (empty($value)) {
            return null;
        }

        $value = Jalali::toLatinDigits(trim($value));
        $value = str_replace(['-', '.'], '/', $value);
        $parts = array_map('intval', explode('/', $value));

        if (count($parts) !== 3) {
            return null;
        }

        [$jy, $jm, $jd] = $parts;

        if ($jy < 1300 || $jy > 1500 || $jm < 1 || $jm > 12 || $jd < 1 || $jd > 31) {
            return null;
        }

        return Jalali::toGregorian($jy, $jm, $jd);
    }
}

if (! function_exists('normalize_mobile')) {
    /**
     * نرمال‌سازی شماره موبایل: تبدیل ارقام فارسی به لاتین، حذف کاراکترهای
     * اضافه، تبدیل 98+/0098 به صفر ابتدای شماره.
     * خروجی نهایی همیشه شبیه 09123456789 است.
     */
    function normalize_mobile(string $value): ?string
    {
        $value = preg_replace('/[^0-9]/', '', Jalali::toLatinDigits($value));

        if (str_starts_with($value, '98') && strlen($value) === 12) {
            $value = '0'.substr($value, 2);
        } elseif (str_starts_with($value, '9') && strlen($value) === 10) {
            $value = '0'.$value;
        }

        if (preg_match('/^09[0-9]{9}$/', $value)) {
            return $value;
        }

        return null;
    }
}

if (! function_exists('format_amount')) {
    /**
     * نمایش مبلغ تومانی با جداکننده هزارگان و ارقام فارسی.
     */
    function format_amount($amount): string
    {
        return Jalali::digits(number_format((float) $amount));
    }
}

if (! function_exists('json_script')) {
    /**
     * رمزگذاری امن داده برای قرارگیری داخل <script type="application/json">.
     *
     * فلگ‌های JSON_HEX_* کاراکترهای خطرناک (< > & " ') را به \uXXXX تبدیل
     * می‌کنند تا نام کاربر نتواند تگ script را بشکند (ضد XSS) و JSON.parse
     * هم متن خام را درست بخواند (خروجی {{ }} در script بین‌متن decode نمی‌شود).
     */
    function json_script($data): string
    {
        return json_encode($data, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    }
}
