<?php $__env->startSection('title', 'ورود به پنل'); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-brand">
            <span class="auth-logo"><?php echo e(config('app.name')); ?></span>
            <p class="auth-sub">مدیریت پروژه، با یک حرکت!</p>
        </div>

        <form method="POST" action="<?php echo e(route('login.attempt')); ?>" class="auth-form" novalidate>
            <?php echo csrf_field(); ?>

            <div class="field">
                <label class="label" for="mobile">شماره همراه</label>
                <input id="mobile" type="tel" name="mobile" value="<?php echo e(old('mobile')); ?>"
                       class="input ltr-input" inputmode="tel" autocomplete="username"
                       placeholder="09123456789" required autofocus>
                <?php $__errorArgs = ['mobile'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="field">
                <label class="label" for="password">کلمه عبور</label>
                <div class="pass-wrap">
                    <input id="password" type="password" name="password" class="input" autocomplete="current-password" required>
                    <button type="button" class="pass-toggle" id="passToggle" aria-label="نمایش کلمه عبور" aria-pressed="false">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                    </button>
                </div>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <label class="checkbox-row">
                <input type="checkbox" name="remember"> مرا به خاطر بسپار
            </label>

            <button type="submit" class="btn btn-primary btn-block">ورود</button>
        </form>

        <div class="auth-alt">
            حساب کاربری ندارید؟ <a href="<?php echo e(route('register')); ?>">ثبت‌نام</a>
        </div>
    </div>

    <div class="auth-demo">
        <strong>حساب‌های دمو</strong> (رمز همه: <code class="ltr-inline">password</code>)
        <span>مالک: <code class="ltr-inline">09120000001</code> · مدیر: <code class="ltr-inline">09120000002</code> · عضو: <code class="ltr-inline">09120000003</code></span>
    </div>
</div>


<script>
    (function () {
        var input = document.getElementById('password');
        var toggle = document.getElementById('passToggle');
        if (!input || !toggle) return;
        toggle.addEventListener('click', function () {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
            toggle.setAttribute('aria-label', show ? 'مخفی کردن کلمه عبور' : 'نمایش کلمه عبور');
            input.focus();
        });
    })();
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/auth/login.blade.php ENDPATH**/ ?>