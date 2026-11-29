<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

/**
 * ورود با شماره موبایل + رمز عبور — صفحهٔ اول پنل.
 *
 * امنیت:
 * - محدودیت ۵ تلاش در دقیقه به‌ازای هر ترکیب IP + موبایل (ضد brute-force)
 * - نرمال‌سازی ارقام فارسی/عربی موبایل
 * - پیام خطای یکسان برای «کاربر وجود ندارد» و «رمز اشتباه» (نبود اطلاعات)
 * - session()->regenerate() بعد از موفقیت (ضد session fixation)
 */
class LoginController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'mobile' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string'],
        ], [
            'mobile.required' => 'شماره همراه را وارد کنید.',
            'password.required' => 'کلمه عبور را وارد کنید.',
        ]);

        $mobile = normalize_mobile($data['mobile']);

        if (! $mobile) {
            throw ValidationException::withMessages([
                'mobile' => 'شماره همراه معتبر نیست.',
            ]);
        }

        $throttleKey = 'login:'.strtolower($request->ip()).'|'.$mobile;

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'mobile' => 'تلاش‌های زیادی انجام شده است؛ پس از '.$seconds.' ثانیه دوباره امتحان کنید.',
            ]);
        }

        if (Auth::attempt(['mobile' => $mobile, 'password' => $data['password']], $request->boolean('remember'))) {
            RateLimiter::clear($throttleKey);

            $user = Auth::user();

            // کاربر غیرفعال‌شده توسط مدیر — بلافاصله بیرون انداختن
            if (! $user->is_active || ! $user->workspace_id) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                throw ValidationException::withMessages([
                    'mobile' => 'دسترسی شما به میزکار فعال نیست؛ با مدیر خود تماس بگیرید.',
                ]);
            }

            $request->session()->regenerate();

            return redirect()->intended(route('dashboard'));
        }

        RateLimiter::hit($throttleKey);

        throw ValidationException::withMessages([
            'mobile' => 'شماره همراه یا کلمه عبور نادرست است.',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
