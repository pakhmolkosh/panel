<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

/**
 * تنظیمات پروفایل شخصی کاربر.
 */
class ProfileController extends Controller
{
    public function show()
    {
        return view('settings.profile', [
            'user' => Auth::user(),
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'job_title' => ['nullable', 'string', 'max:100'],
            'birth_date_j' => ['nullable', 'string', 'max:12'],
            'avatar_color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ], [
            'name.required' => 'نام را وارد کنید.',
        ]);

        $user->update([
            'name' => $data['name'],
            'job_title' => $data['job_title'] ?? null,
            'birth_date' => jalali_input($data['birth_date_j'] ?? null),
            'avatar_color' => $data['avatar_color'] ?? $user->avatar_color,
        ]);

        return redirect()->route('settings.profile')->with('success', 'پروفایل ذخیره شد.');
    }

    /** تغییر رمز عبور با تأیید رمز فعلی */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'max:64', 'confirmed', 'regex:/^(?=.*\p{L})(?=.*\p{N}).+$/u'],
        ], [
            'current_password.required' => 'کلمه عبور فعلی را وارد کنید.',
            'password.required' => 'کلمه عبور جدید را وارد کنید.',
            'password.min' => 'کلمه عبور باید حداقل ۸ کاراکتر باشد.',
            'password.regex' => 'کلمه عبور باید حداقل ۸ کاراکتر و شامل حرف و عدد باشد.',
            'password.confirmed' => 'تکرار کلمه عبور مطابقت ندارد.',
        ]);

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'کلمه عبور فعلی نادرست است.']);
        }

        $user->update(['password' => $data['password']]);

        // باطل شدن سشن‌های دیگر دستگاه‌ها بعد از تغییر رمز
        Auth::guard('web')->logoutOtherDevices($data['password']);

        return redirect()->route('settings.profile')->with('success', 'کلمه عبور تغییر کرد.');
    }
}
