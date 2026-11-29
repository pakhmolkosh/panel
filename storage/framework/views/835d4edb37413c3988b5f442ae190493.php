<?php $__env->startSection('title', 'ثبت‌نام'); ?>

<?php $__env->startSection('content'); ?>
<div class="auth-wrap">
    <div class="auth-card">
        <div class="auth-brand">
            <span class="auth-logo"><?php echo e(config('app.name')); ?></span>
            <p class="auth-sub">میزکار تیم خود را بسازید</p>
        </div>

        <form method="POST" action="<?php echo e(route('register.store')); ?>" class="auth-form" novalidate>
            <?php echo csrf_field(); ?>

            <div class="field">
                <label class="label" for="name">نام و نام خانوادگی</label>
                <input id="name" type="text" name="name" value="<?php echo e(old('name')); ?>" class="input" required autofocus>
                <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="field">
                <label class="label" for="mobile">شماره همراه</label>
                <input id="mobile" type="tel" name="mobile" value="<?php echo e(old('mobile')); ?>"
                       class="input ltr-input" inputmode="tel" placeholder="09123456789" required>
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
                <label class="label" for="workspace_name">نام شرکت یا تیم (میزکار)</label>
                <input id="workspace_name" type="text" name="workspace_name" value="<?php echo e(old('workspace_name')); ?>" class="input" required>
                <?php $__errorArgs = ['workspace_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <div class="field">
                <label class="label" for="password">کلمه عبور (حداقل ۸ کاراکتر، شامل حرف و عدد)</label>
                <input id="password" type="password" name="password" class="input" autocomplete="new-password" required minlength="8">
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <button type="submit" class="btn btn-primary btn-block">ایجاد میزکار و ورود</button>
        </form>

        <div class="auth-alt">
            حساب دارید؟ <a href="<?php echo e(route('login')); ?>">ورود</a>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.guest', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/auth/register.blade.php ENDPATH**/ ?>