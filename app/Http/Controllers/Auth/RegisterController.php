<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Workspace;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * ثبت‌نام — ساخت میزکار جدید به‌همراه کاربر مالک.
 * عضوها را مالک بعداً از «تنظیمات ← اعضا» اضافه می‌کند (یا با کد دعوت).
 */
class RegisterController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'mobile' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'max:64', 'regex:/^(?=.*\p{L})(?=.*\p{N}).+$/u'],
            'workspace_name' => ['required', 'string', 'max:120'],
        ], [
            'name.required' => 'نام را وارد کنید.',
            'mobile.required' => 'شماره همراه را وارد کنید.',
            'password.required' => 'کلمه عبور را وارد کنید.',
            'password.regex' => 'کلمه عبور باید حداقل ۸ کاراکتر و شامل حرف و عدد باشد.',
            'password.min' => 'کلمه عبور باید حداقل ۸ کاراکتر باشد.',
            'workspace_name.required' => 'نام شرکت یا تیم را وارد کنید.',
        ]);

        $mobile = normalize_mobile($data['mobile']);

        if (! $mobile) {
            return back()->withErrors(['mobile' => 'شماره همراه معتبر نیست.'])->withInput();
        }

        if (User::where('mobile', $mobile)->exists()) {
            return back()->withErrors(['mobile' => 'این شماره همراه قبلاً ثبت شده است.'])->withInput();
        }

        $workspace = Workspace::create([
            'name' => $data['workspace_name'],
            'join_code' => Workspace::generateJoinCode(),
        ]);

        $user = User::create([
            'workspace_id' => $workspace->id,
            'name' => $data['name'],
            'mobile' => $mobile,
            'password' => $data['password'], // cast 'hashed' خودش هش می‌کند
            'role' => 'owner',
            'avatar_color' => User::pickAvatarColor(),
        ]);

        $workspace->update(['owner_id' => $user->id]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }
}
