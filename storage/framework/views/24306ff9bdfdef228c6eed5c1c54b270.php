<?php $__env->startSection('title', 'پروفایل من'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-head">
    <h1 class="page-title">پروفایل من</h1>
    <p class="page-sub"><?php echo e(auth()->user()->mobile); ?> · <?php echo e(auth()->user()->workspace->name); ?></p>
</div>

<div class="grid-dashboard">
    <section class="card">
        <div class="card-header"><h2 class="card-title">اطلاعات شخصی</h2></div>
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('settings.profile.update')); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="field">
                    <label class="label">نام</label>
                    <input type="text" name="name" class="input" value="<?php echo e($user->name); ?>" required maxlength="100">
                </div>
                <div class="field-row">
                    <div class="field">
                        <label class="label">سِمت شغلی</label>
                        <input type="text" name="job_title" class="input" value="<?php echo e($user->job_title); ?>" maxlength="100">
                    </div>
                    <div class="field">
                        <label class="label">تاریخ تولد (شمسی)</label>
                        <input type="text" name="birth_date_j" class="input ltr-input" placeholder="1370/03/15" dir="ltr"
                               value="<?php echo e($user->birth_date ? jdate($user->birth_date) : ''); ?>">
                        <div class="hint">تولد شما در داشبورد تیم جشن گرفته می‌شود 🎉</div>
                    </div>
                </div>
                <div class="field">
                    <label class="label">رنگ آواتار</label>
                    <div class="color-row">
                        <?php $__currentLoopData = \App\Models\User::AVATAR_COLORS; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="color-swatch">
                                <input type="radio" name="avatar_color" value="<?php echo e($color); ?>" <?php if($user->avatar_color === $color): echo 'checked'; endif; ?>>
                                <span style="background: <?php echo e($color); ?>"></span>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">ذخیره</button>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header"><h2 class="card-title">تغییر کلمه عبور</h2></div>
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('settings.profile.password')); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="field">
                    <label class="label">کلمه عبور فعلی</label>
                    <input type="password" name="current_password" class="input" required autocomplete="current-password">
                </div>
                <div class="field-row">
                    <div class="field">
                        <label class="label">کلمه عبور جدید</label>
                        <input type="password" name="password" class="input" required minlength="8" autocomplete="new-password">
                    </div>
                    <div class="field">
                        <label class="label">تکرار جدید</label>
                        <input type="password" name="password_confirmation" class="input" required autocomplete="new-password">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">تغییر رمز</button>
            </form>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/settings/profile.blade.php ENDPATH**/ ?>