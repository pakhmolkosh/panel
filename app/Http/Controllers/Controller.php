<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

/**
 * کنترلر پایه — Authorize::can + validation آماده.
 * هر کنترلر ماژولی از این کلاس ارث می‌برد و در سازنده‌اش
 * مدل مربوطه را با authorizeResource/authorize مقید می‌کند.
 */
abstract class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;
}
