<?php $__env->startSection('title', 'گفتگو'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-head">
    <h1 class="page-title">گفتگو</h1>
    <div class="btn-row">
        <button type="button" class="btn btn-primary" data-modal-open="groupModal">+ گروه جدید</button>
    </div>
</div>

<div class="chat-list-card card">
    <div class="task-table">
        <?php $__empty_1 = true; $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $conversation): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('chat.show', $conversation)); ?>" class="chat-list-row <?php echo e($conversation->unread ? 'chat-unread' : ''); ?>">
                <?php if($conversation->type === 'private'): ?>
                    <span class="avatar" style="background: <?php echo e($conversation->display_color); ?>"><?php echo e(mb_substr($conversation->display_name, 0, 1)); ?></span>
                    <span class="chat-list-icon" title="گفتگوی شخصی">👤</span>
                <?php else: ?>
                    <span class="avatar avatar-group">#</span>
                <?php endif; ?>
                <div class="task-row-main">
                    <div class="task-row-title">
                        <?php echo e($conversation->display_name); ?>

                        <?php if($conversation->project_id): ?> <span class="badge badge-soft">پروژه</span> <?php endif; ?>
                    </div>
                    <div class="task-row-sub">
                        <?php echo e($conversation->latestMessage?->user?->name ? $conversation->latestMessage->user->name.': ' : ''); ?>

                        <?php echo e($conversation->latestMessage?->body ?? ($conversation->latestMessage?->type === 'file' ? '📎 فایل' : ($conversation->latestMessage?->type === 'poll' ? '📊 نظرسنجی' : 'بدون پیام'))); ?>

                    </div>
                </div>
                <?php if($conversation->unread): ?>
                    <span class="unread-badge"><?php echo e(fa_num($conversation->unread)); ?></span>
                <?php endif; ?>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty p-4">
                هنوز گفتگویی ندارید. از دکمهٔ «گروه جدید» شروع کنید یا از داشبورد با همکارها چت کنید.
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="field mt-3">
    <label class="label">شروع گفتگوی شخصی با همکار</label>
    <div class="checkbox-grid">
        <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <form method="POST" action="<?php echo e(route('chat.private', $member)); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="member-pick">
                    <span class="avatar avatar-xs" style="background: <?php echo e($member->avatar_color); ?>"><?php echo e($member->initials()); ?></span>
                    <?php echo e($member->name); ?>

                </button>
            </form>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>


<div class="modal-backdrop" id="groupModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="گروه جدید">
        <div class="modal-head">
            <h3>گروه گفتگوی جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="<?php echo e(route('chat.groups.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label class="label">نام گروه</label>
                <input type="text" name="name" class="input" required maxlength="120">
            </div>
            <div class="field">
                <label class="label">اعضا (حداقل یک نفر)</label>
                <div class="checkbox-grid">
                    <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <label class="checkbox-row">
                            <input type="checkbox" name="participants[]" value="<?php echo e($member->id); ?>">
                            <span class="avatar avatar-xs" style="background: <?php echo e($member->avatar_color); ?>"><?php echo e($member->initials()); ?></span>
                            <?php echo e($member->name); ?>

                        </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ساخت گروه</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/chat/index.blade.php ENDPATH**/ ?>