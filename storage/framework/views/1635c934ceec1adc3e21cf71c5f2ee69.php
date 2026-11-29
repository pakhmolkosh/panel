<?php $__env->startSection('title', 'پرونده مشتریان'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-head">
    <div>
        <h1 class="page-title">پرونده مشتریان (CRM)</h1>
        <p class="page-sub"><?php echo e(fa_num($customers->count())); ?> مشتری</p>
    </div>
    <div class="btn-row">
        <button type="button" class="btn btn-ghost" data-modal-open="groupModal">+ گروه مشتریان</button>
        <button type="button" class="btn btn-primary" data-modal-open="customerModal">+ مشتری جدید</button>
    </div>
</div>

<div class="toolbar">
    <form class="topbar-search" method="GET" action="<?php echo e(route('crm.index')); ?>">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>
        <input type="search" name="q" class="search-input" placeholder="جستجوی نام/شرکت/تلفن…" value="<?php echo e(request('q')); ?>">
        <?php if(request('group')): ?>
            <input type="hidden" name="group" value="<?php echo e(request('group')); ?>">
        <?php endif; ?>
    </form>
    <div class="filter-chips">
        <a href="<?php echo e(route('crm.index', array_filter(request()->query(), fn ($v, $k) => $k !== 'group', ARRAY_FILTER_USE_BOTH))); ?>"
           class="chip <?php echo e(! request('group') ? 'chip-active' : ''); ?>">همه</a>
        <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a href="<?php echo e(route('crm.index', array_merge(request()->query(), ['group' => $group->id]))); ?>"
               class="chip <?php echo e(request('group') == $group->id ? 'chip-active' : ''); ?>"><?php echo e($group->name); ?></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</div>

<div class="card">
    <div class="task-table">
        <?php $__empty_1 = true; $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <a href="<?php echo e(route('crm.show', $customer)); ?>" class="task-table-row">
                <span class="avatar" style="background: <?php echo e($customer->group?->color ?? '#6b7280'); ?>22; color: <?php echo e($customer->group?->color ?? '#6b7280'); ?>">
                    <?php echo e(mb_substr($customer->name, 0, 1)); ?>

                </span>
                <div class="task-table-main">
                    <div class="task-row-title"><?php echo e($customer->name); ?> <?php if($customer->company): ?> <span class="text-muted">(<?php echo e($customer->company); ?>)</span> <?php endif; ?></div>
                    <div class="task-table-meta">
                        <?php if($customer->phone): ?> <span class="ltr-inline"><?php echo e($customer->phone); ?></span> <?php endif; ?>
                        <?php if($customer->group): ?> <span class="badge badge-soft"><?php echo e($customer->group->name); ?></span> <?php endif; ?>
                        <?php if($customer->owner): ?> <span class="text-muted">مسئول: <?php echo e($customer->owner->name); ?></span> <?php endif; ?>
                    </div>
                </div>
                <?php if($customer->unpaid_count): ?>
                    <span class="badge badge-danger"><?php echo e(fa_num($customer->unpaid_count)); ?> سند معوق</span>
                <?php endif; ?>
            </a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="empty p-4">مشتری‌ای یافت نشد.</div>
        <?php endif; ?>
    </div>
</div>


<div class="modal-backdrop" id="customerModal" hidden>
    <div class="modal modal-lg" role="dialog" aria-modal="true" aria-label="مشتری جدید">
        <div class="modal-head">
            <h3>مشتری جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="<?php echo e(route('crm.store')); ?>">
            <?php echo csrf_field(); ?>
            <?php echo $__env->make('crm.partials.customer-form', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ثبت مشتری</button>
            </div>
        </form>
    </div>
</div>


<div class="modal-backdrop" id="groupModal" hidden>
    <div class="modal" role="dialog" aria-modal="true" aria-label="گروه مشتریان">
        <div class="modal-head">
            <h3>گروه مشتریان جدید</h3>
            <button type="button" class="icon-btn" data-modal-close aria-label="بستن">✕</button>
        </div>
        <form method="POST" action="<?php echo e(route('crm.groups.store')); ?>">
            <?php echo csrf_field(); ?>
            <div class="field">
                <label class="label">نام گروه</label>
                <input type="text" name="name" class="input" required maxlength="80">
            </div>
            <div class="modal-foot">
                <button type="button" class="btn btn-ghost" data-modal-close>انصراف</button>
                <button type="submit" class="btn btn-primary">ثبت گروه</button>
            </div>
        </form>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/mbsjir/panel/resources/views/crm/index.blade.php ENDPATH**/ ?>