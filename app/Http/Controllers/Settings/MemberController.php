<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

/**
 * مدیریت اعضای میزکار — فقط مدیران و مالک.
 *
 * قواعد دسترسی:
 * - admin: می‌تواند عضو معمولی اضافه/غیرفعال کند و رمز اعضا را بازنشانی کند
 * - owner: همهٔ کارها؛ فقط مالک می‌تواند نقش ادمین بدهد یا مدیر را غیرفعال کند
 * - هیچ‌کس نمی‌تواند خودش را غیرفعال کند یا مالک را دستکاری کند
 */
class MemberController extends Controller
{
    public function index()
    {
        abort_unless(Auth::user()->isAdmin(), 403, 'دسترسی فقط برای مدیران');

        $members = Auth::user()->workspace->users()->orderBy('name')->get();

        return view('settings.members', [
            'members' => $members,
        ]);
    }

    /** افزودن عضو جدید (پیشنهاد رمز اولیه نمایش داده می‌شود) */
    public function store(Request $request)
    {
        $actor = Auth::user();
        abort_unless($actor->isAdmin(), 403, 'دسترسی فقط برای مدیران');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'mobile' => ['required', 'string', 'max:30'],
            'password' => ['required', 'string', 'min:8', 'max:64', 'regex:/^(?=.*\p{L})(?=.*\p{N}).+$/u'],
            'job_title' => ['nullable', 'string', 'max:100'],
        ], [
            'name.required' => 'نام را وارد کنید.',
            'password.regex' => 'رمز اولیه باید حداقل ۸ کاراکتر و شامل حرف و عدد باشد.',
            'mobile.required' => 'شماره همراه را وارد کنید.',
            'password.required' => 'رمز اولیه را وارد کنید.',
            'password.min' => 'رمز باید حداقل ۸ کاراکتر باشد.',
        ]);

        $mobile = normalize_mobile($data['mobile']);
        if (! $mobile) {
            return back()->withErrors(['mobile' => 'شماره همراه معتبر نیست.'])->withInput();
        }
        if (User::where('mobile', $mobile)->exists()) {
            return back()->withErrors(['mobile' => 'این شماره قبلاً ثبت شده است.'])->withInput();
        }

        $user = User::create([
            'workspace_id' => $actor->workspace_id,
            'name' => $data['name'],
            'mobile' => $mobile,
            'password' => $data['password'],
            'role' => 'member', // فقط مالک می‌تواند ادمین بسازد
            'job_title' => $data['job_title'] ?? null,
            'avatar_color' => User::pickAvatarColor(),
        ]);

        return redirect()->route('settings.members')->with('success', 'عضو جدید اضافه شد.');
    }

    /** تغییر نقش — فقط مالک */
    public function updateRole(Request $request, User $member)
    {
        $actor = Auth::user();
        abort_unless($actor->isOwner(), 403, 'تغییر نقش فقط توسط مالک میزکار');
        abort_if($member->workspace_id !== $actor->workspace_id, 403);
        abort_if($member->id === $actor->id, 403, 'نقش خودتان را نمی‌توانید تغییر دهید');

        $data = $request->validate([
            'role' => ['required', 'in:admin,member'],
        ]);

        $member->update(['role' => $data['role']]);

        return redirect()->route('settings.members')->with('success', 'نقش عضو تغییر کرد.');
    }

    /** فعال/غیرفعال کردن */
    public function toggleActive(User $member)
    {
        $actor = Auth::user();
        abort_unless($actor->isAdmin(), 403);
        abort_if($member->workspace_id !== $actor->workspace_id, 403);
        abort_if($member->isOwner(), 403, 'میزکار مالک را نمی‌توانید غیرفعال کنید');
        abort_if($member->id === $actor->id, 403, 'خودتان را نمی‌توانید غیرفعال کنید');
        // ادمین نمی‌تواند ادمین دیگر را غیرفعال کند؛ فقط مالک
        abort_if($member->isAdmin() && ! $actor->isOwner(), 403);

        $member->update(['is_active' => ! $member->is_active]);

        return redirect()->route('settings.members')->with('success',
            $member->is_active ? 'عضو فعال شد.' : 'عضو غیرفعال شد.');
    }

    /** بازنشانی رمز عضو توسط مدیر */
    public function resetPassword(User $member)
    {
        $actor = Auth::user();
        abort_unless($actor->isAdmin(), 403);
        abort_if($member->workspace_id !== $actor->workspace_id, 403);
        abort_if($member->isOwner(), 403);
        abort_if($member->isAdmin() && ! $actor->isOwner(), 403);

        // رمز تصادفی امن + نمایش یک‌بارمصرف به مدیر
        $newPassword = Str::password(12, symbols: false);

        $member->update(['password' => $newPassword]);

        return redirect()->route('settings.members')
            ->with('reset_password', $newPassword)
            ->with('reset_user', $member->name);
    }
}
