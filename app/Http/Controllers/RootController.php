<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

/**
 * ریشه سایت:
 * - مهمان → صفحه لاگین (صفحه اول پنل)
 * - کاربر واردشده → داشبورد
 */
class RootController extends Controller
{
    public function __invoke()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return redirect()->route('login');
    }
}
