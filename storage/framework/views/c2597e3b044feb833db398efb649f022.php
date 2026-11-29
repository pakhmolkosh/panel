<?php $__env->startSection('title', 'مدیریت اعضا'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-head">
    <div>
        <h1 class="page-title">اعضای میزکار</h1>
        <p class="page-sub"><?php echo e(fa_num($members->count())); ?> عضو · کد دعوت: <code class="ltr-inline"><?php echo e(auth()->user()->workspace->join_code); ?></code></p>
    </div>
    <button type="button" class="btn btn-primary" data-modal-open="memberModal">+ عضو جدید</button>
</div>

<div class="card">
    <div class="task-table">
        <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="task-table-row">
                <?php echo $__env->make('components.avatar', ['user' => $member], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                <div class="task-table-main">
                    <div class="task-row-title">
                        <?php echo e($member->name); ?>

                        <?php if($member->isOwner()): ?> <span class="badge badge-info">مالک</span>
                        <?php elseif($member->isAdmin()): ?> <span class="badge badge-soft">مدیر</span>
                        <?php else: ?> <span class="badge badge-soft">عضو</span> <?php endif; ?>
                        <?php if(! $member->is_active): ?> <span class="badge badge-danger">غیرفعال</span> <?php endif; ?>
                    </div>
                    <div class="task-table-meta">
                        <span class="ltr-inline"><?php echo e($member->mobile); ?></span>
                        <?php if($member->job_title): ?> · <?php echo e($member->job_title); ?> <?php endif; ?>
                    </div>
                </div>
                <div class="btn-row">
                    <?php if(auth()->user()->isOwner() && $member->id !== auth()->id()): ?>
                        <form method="POST" action="<?php echo e(route('settings.members.role', $member)); ?>" class="stage-form">
                            <?php echo csrf_field(); ?>
                            <select name="role" class="select select-sm" onchange="this.form.submit()">
                                <option value="member" <?php if($member->role === 'member'): echo 'selected'; endif; ?>>عضو</option>
                                <option value="admin" <?php if($member->role === 'admin'): echo 'selected'; endif; ?>>مدیر</option>
                            </select>
                        </form>
                    <?php endif; ?>
                    <?php if(! $member->isOwner() && $member->id !== auth()->id() && (auth()->user()->isOwner() || ! $member->isAdmin())): ?>
                        <form method="POST" action="<?php echo e(route('settings.members.reset', $member)); ?>"
                              onsubmit="return confirm('رمز این عضو بازنشانی شود؟')">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-ghost btn-sm">ریست رمز</button>
                        </form>
                        <form method="POST" action="<?php echo e(route('settings.members.toggle', $member)); ?>">
                            <?php echo csrf_field(); ?>
                            <button class="btn btn-ghost btn-sm"><?php echo e($member->is_active ? 'غیرفعال' : 'فعال'); ?></button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>


<div class="modal-backdrop" id="memberModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="عضو جدید">
        <div class="modal-head">
            <h3>افزودن عضو جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="<?php echo e(route('settings.members.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label class="label">نام</label>
                <input type="text" name="name" class="input" required maxlength="100">
            </div>
            <div class="field">
                <label class="label">شماره همراه</label>
                <input type="tel" name="mobile" class="input ltr-input" placeholder="09123456789" dir="ltr" required>
            </div>
            <div class="field">
                <label class="label">سِمت (اختیاری)</label>
                <input type="text" name="job_title" class="input" maxlength="100">
            </div>
            <div class="field">
                <label class="label">رمز اولیه</label>
                <input type="text" name="password" class="input ltr-input" dir="ltr" required minlength="8" value="">
                <div class="hint">حداقل ۸ کاراکتر — بعداً خودش می‌تواند عوض کند.</div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">افزودن عضو</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/settings/members.blade.php ENDPATH**/ ?>