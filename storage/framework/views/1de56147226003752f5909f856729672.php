<?php $__env->startSection('title', $conversation->type === 'private' ? 'گفتگو' : $conversation->name); ?>

<?php $__env->startSection('content'); ?>
<div class="chat-pane-wrap">

    <div class="chat-header">
        <a href="<?php echo e(route('chat.index')); ?>" class="icon-btn" aria-label="بازگشت">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M10 19l-7-7 7-7M3 12h18"/></svg>
        </a>
        <div class="chat-header-main">
            <?php if($conversation->type === 'private'): ?>
                <?php $other = $participants->firstWhere('id', '!=', auth()->id()); ?>
                <span class="avatar avatar-sm" style="background: <?php echo e($other?->avatar_color); ?>"><?php echo e(mb_substr($other?->name ?? '?', 0, 1)); ?></span>
                <div>
                    <div class="chat-header-name"><?php echo e($other?->name ?? 'گفتگو'); ?></div>
                    <div class="chat-header-sub"><?php echo e(fa_num($participants->count())); ?> نفر</div>
                </div>
            <?php else: ?>
                <span class="avatar avatar-group avatar-sm">#</span>
                <div>
                    <div class="chat-header-name"><?php echo e($conversation->name); ?></div>
                    <div class="chat-header-sub"><?php echo e(fa_num($participants->count())); ?> عضو <?php if($conversation->project_id): ?> · گروه پروژه <?php endif; ?></div>
                </div>
            <?php endif; ?>
        </div>
        <button type="button" class="icon-btn" data-modal-open="membersModal" title="اعضا">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 20h5v-2a4 4 0 00-3-3.87M9 20H4v-2a4 4 0 013-3.87m6-1.13a4 4 0 10-4-4 4 4 0 004 4zm6-4a3 3 0 11-3-3"/></svg>
        </button>
    </div>

    <div class="chat-messages" id="chatMessages" data-last-id="<?php echo e($lastMessageId); ?>">
        <?php $__currentLoopData = $messages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $message): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php echo $__env->make('chat.partials.message', ['message' => $message], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div id="chatEnd"></div>
    </div>

    <form class="chat-input" id="chatForm" data-conversation="<?php echo e($conversation->id); ?>" enctype="multipart/form-data">
        <button type="button" class="icon-btn" id="chatFileBtn" title="فایل یا ویس">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M21.44 11.05l-9.19 9.19a6 6 0 01-8.49-8.49l9.19-9.19a4 4 0 015.66 5.66l-9.2 9.19a2 2 0 01-2.83-2.83l8.49-8.48"/></svg>
        </button>
        <input type="file" id="chatFile" name="file" accept=".jpg,.jpeg,.png,.gif,.webp,.pdf,.doc,.docx,.xlsx,.xls,.zip,.txt,.mp3,.m4a,.ogg,.webm" hidden>

        <button type="button" class="icon-btn" id="chatVoiceBtn" title="پیام صوتی" <?php if(! (isset($_SERVER['HTTP_USER_AGENT']) && str_contains($_SERVER['HTTP_USER_AGENT'] ?? '', 'Chrome'))): ?> <?php endif; ?>>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1a3 3 0 00-3 3v8a3 3 0 006 0V4a3 3 0 00-3-3zM19 10v2a7 7 0 01-14 0v-2M12 19v3"/></svg>
        </button>

        <textarea name="body" id="chatBody" class="chat-textarea" rows="1" placeholder="پیام…" maxlength="3000"></textarea>

        <button type="button" class="icon-btn" data-modal-open="pollModal" title="نظرسنجی">📊</button>

        <button type="submit" class="btn btn-primary icon-btn send-btn" aria-label="ارسال">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2L11 13M22 2l-7 20-4-9-9-4 20-7z"/></svg>
        </button>
    </form>

    <div class="chat-voice-hint" id="voiceHint" hidden>🔴 در حال ضبط… برای پایان دوباره بزنید</div>
</div>


<div class="modal-backdrop" id="pollModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="نظرسنجی">
        <div class="modal-head">
            <h3>نظرسنجی جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form id="pollForm" data-conversation="<?php echo e($conversation->id); ?>">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label class="label">سؤال</label>
                <input type="text" name="question" class="input" required maxlength="200">
            </div>
            <div class="field">
                <label class="label">گزینه‌ها (۲ تا ۶)</label>
                <input type="text" name="options[]" class="input mb-1" required maxlength="100">
                <input type="text" name="options[]" class="input mb-1" required maxlength="100">
                <input type="text" name="options[]" class="input mb-1" maxlength="100">
                <input type="text" name="options[]" class="input mb-1" maxlength="100">
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ارسال نظرسنجی</button>
            </div>
        </form>
    </div>
</div>


<div class="modal-backdrop" id="membersModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="اعضای گفتگو">
        <div class="modal-head">
            <h3>اعضای گفتگو</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <div class="modal-body task-list">
            <?php $__currentLoopData = $participants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="colleague-row">
                    <?php echo $__env->make('components.avatar', ['user' => $p], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
                    <div class="task-row-main">
                        <div class="task-row-title"><?php echo e($p->name); ?></div>
                        <div class="task-row-sub"><?php echo e($p->job_title ?: 'عضو'); ?></div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script src="<?php echo e(asset('assets/js/chat.js')); ?>"></script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/chat/show.blade.php ENDPATH**/ ?>