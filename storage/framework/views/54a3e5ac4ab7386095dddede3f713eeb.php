<?php $__env->startSection('title', 'یادداشت‌ها'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-head">
    <div>
        <h1 class="page-title">یادداشت‌های شخصی</h1>
        <p class="page-sub">فقط خودتان به یادداشت‌هایتان دسترسی دارید.</p>
    </div>
    <div class="btn-row">
        <a href="<?php echo e(route('notes.index', ['archived' => '1'])); ?>" class="btn btn-ghost <?php echo e($showArchived ? '' : ''); ?>">آرشیو</a>
        <a href="<?php echo e(route('notes.index')); ?>" class="btn btn-ghost <?php echo e(! $showArchived ? '' : ''); ?>">فعال</a>
        <button type="button" class="btn btn-primary" data-modal-open="noteModal">+ یادداشت</button>
    </div>
</div>

<?php if($notes->isEmpty()): ?>
    <div class="card"><div class="card-body empty">
        <?php echo e($showArchived ? 'آرشیو خالی است.' : 'هنوز یادداشتی ندارید.'); ?>

    </div></div>
<?php endif; ?>

<div class="notes-grid">
    <?php $__currentLoopData = $notes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $note): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="note-card card">
            <div class="card-header">
                <h3 class="card-title"><?php echo e($note->title ?: 'بدون عنوان'); ?></h3>
                <span class="text-muted"><?php echo e(jdate($note->updated_at, 'Y/m/d')); ?></span>
            </div>
            <div class="card-body">
                <p class="pre-wrap"><?php echo e($note->body); ?></p>
            </div>
            <div class="note-foot">
                <button type="button" class="btn btn-ghost btn-sm" data-modal-open="noteEdit-<?php echo e($note->id); ?>">ویرایش</button>
                <form method="POST" action="<?php echo e(route('notes.archive', $note)); ?>">
                    <?php echo csrf_field(); ?>
                    <button class="btn btn-ghost btn-sm"><?php echo e($note->is_archived ? 'بازگردانی' : 'آرشیو'); ?></button>
                </form>
                <form method="POST" action="<?php echo e(route('notes.destroy', $note)); ?>" onsubmit="return confirm('حذف یادداشت؟')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button class="btn btn-danger btn-sm">حذف</button>
                </form>
            </div>

            
            <div class="modal-backdrop" id="noteEdit-<?php echo e($note->id); ?>" hidden>
                <div class="modal" role="dialog" aria-modal="true" aria-label="ویرایش یادداشت">
                    <div class="modal-head">
                        <h3>ویرایش یادداشت</h3>
                        <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
                    </div>
                    <form method="POST" action="<?php echo e(route('notes.update', $note)); ?>">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>
                        <div class="field">
                            <label class="label">عنوان</label>
                            <input type="text" name="title" class="input" value="<?php echo e($note->title); ?>" maxlength="150">
                        </div>
                        <div class="field">
                            <label class="label">متن</label>
                            <textarea name="body" class="textarea" rows="6" required><?php echo e($note->body); ?></textarea>
                        </div>
                        <div class="modal-foot">
                            <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                            <button type="submit" class="btn btn-primary">ذخیره</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>


<div class="modal-backdrop" id="noteModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="یادداشت جدید">
        <div class="modal-head">
            <h3>یادداشت جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="<?php echo e(route('notes.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label class="label">عنوان (اختیاری)</label>
                <input type="text" name="title" class="input" maxlength="150">
            </div>
            <div class="field">
                <label class="label">متن</label>
                <textarea name="body" class="textarea" rows="6" required></textarea>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ثبت</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/notes/index.blade.php ENDPATH**/ ?>