<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * تنظیمات میزکار (نام سازمان و کد دعوت).
 */
class WorkspaceController extends Controller
{
    public function show()
    {
        return view('settings.workspace', [
            'workspace' => Auth::user()->workspace,
        ]);
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        abort_unless($user->isAdmin(), 403, 'دسترسی فقط برای مدیران');

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'color' => ['nullable', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ], [
            'name.required' => 'نام میزکار را وارد کنید.',
        ]);

        $user->workspace->update([
            'name' => $data['name'],
            'color' => $data['color'] ?? $user->workspace->color,
        ]);

        return redirect()->route('settings.workspace')->with('success', 'تنظیمات میزکار ذخیره شد.');
    }
}
