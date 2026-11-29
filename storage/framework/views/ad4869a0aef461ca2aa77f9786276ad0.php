<?php $__env->startSection('title', 'تنظیمات میزکار'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-head">
    <h1 class="page-title">تنظیمات میزکار</h1>
    <p class="page-sub">نام و رنگ سازمان شما</p>
</div>

<div class="grid-dashboard">
    <section class="card">
        <div class="card-header"><h2 class="card-title">اطلاعات میزکار</h2></div>
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('settings.workspace.update')); ?>">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PUT'); ?>
                <div class="field">
                    <label class="label">نام میزکار</label>
                    <input type="text" name="name" class="input" value="<?php echo e($workspace->name); ?>" required maxlength="120">
                </div>
                <div class="field">
                    <label class="label">رنگ هویتی</label>
                    <input type="color" name="color" class="color-input" value="<?php echo e($workspace->color); ?>">
                </div>
                <?php if(auth()->user()->isAdmin()): ?>
                    <button type="submit" class="btn btn-primary">ذخیره</button>
                <?php endif; ?>
            </form>
        </div>
    </section>

    <section class="card">
        <div class="card-header"><h2 class="card-title">کد دعوت عضو</h2></div>
        <div class="card-body">
            <p class="text-muted">با این کد می‌توانید اعضا را راهنمایی کنید؛ عضوها را مدیران از بخش «مدیریت اعضا» اضافه می‌کنند.</p>
            <div class="join-code ltr-inline"><?php echo e($workspace->join_code); ?></div>
        </div>
    </section>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/settings/workspace.blade.php ENDPATH**/ ?>