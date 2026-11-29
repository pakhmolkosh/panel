
<?php
    $editTask = $task ?? null;
    $selectedAssignees = $editTask?->assignees->pluck('id')->all() ?? [];
    $selectedLabels = $editTask?->labels->pluck('id')->all() ?? [];
    $statusLabels = ['todo' => 'انجام‌نشده', 'doing' => 'در حال انجام', 'done' => 'انجام‌شده'];
    $priorityLabels = ['low' => 'کم', 'medium' => 'متوسط', 'high' => 'زیاد'];
    $recurringLabels = ['none' => 'بدون تکرار', 'daily' => 'روزانه', 'weekly' => 'هفتگی', 'monthly' => 'ماهانه'];
?>

<div class="field">
    <label class="label">عنوان وظیفه</label>
    <input type="text" name="title" class="input" value="<?php echo e($editTask->title ?? old('title')); ?>" required maxlength="200">
</div>

<div class="field">
    <label class="label">توضیحات</label>
    <textarea name="description" class="textarea" rows="3" maxlength="5000"><?php echo e($editTask->description ?? old('description')); ?></textarea>
</div>

<div class="field-row">
    <div class="field">
        <label class="label">وضعیت</label>
        <select name="status" class="select">
            <?php $__currentLoopData = $statusLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($key); ?>" <?php if(($editTask->status ?? 'todo') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
    <div class="field">
        <label class="label">وزن (اولویت)</label>
        <select name="priority" class="select">
            <?php $__currentLoopData = $priorityLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($key); ?>" <?php if(($editTask->priority ?? 'medium') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
</div>

<div class="field-row">
    <div class="field">
        <label class="label">تاریخ شروع (شمسی)</label>
        <input type="text" name="start_date_j" class="input ltr-input" placeholder="1405/08/25" dir="ltr"
               value="<?php echo e($editTask?->start_date ? jdate($editTask->start_date) : old('start_date_j')); ?>">
    </div>
    <div class="field">
        <label class="label">مهلت انجام (شمسی)</label>
        <input type="text" name="due_date_j" class="input ltr-input" placeholder="1405/09/02" dir="ltr"
               value="<?php echo e($editTask?->due_date ? jdate($editTask->due_date) : old('due_date_j')); ?>">
    </div>
</div>

<div class="field">
    <label class="label">تکرارشونده</label>
    <select name="recurring" class="select">
        <?php $__currentLoopData = $recurringLabels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($key); ?>" <?php if(($editTask->recurring ?? 'none') === $key): echo 'selected'; endif; ?>><?php echo e($label); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
    <div class="hint">وظیفهٔ تکرارشونده بعد از انجام، خودکار نسخهٔ بعدی می‌سازد.</div>
</div>

<div class="field">
    <label class="label">انجام‌دهنده‌ها (می‌توانید چند نفر انتخاب کنید)</label>
    <div class="checkbox-grid">
        <?php $__currentLoopData = $projectMembers ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <label class="checkbox-row">
                <input type="checkbox" name="assignees[]" value="<?php echo e($pm->id); ?>" <?php if(in_array($pm->id, $selectedAssignees)): echo 'checked'; endif; ?>>
                <span class="avatar avatar-xs" style="background: <?php echo e($pm->avatar_color); ?>"><?php echo e($pm->initials()); ?></span>
                <?php echo e($pm->name); ?>

            </label>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <div class="hint">اگر هیچ‌کس انتخاب نشود، وظیفه «بدون انجام‌دهنده» می‌ماند.</div>
</div>

<?php if(($labels ?? collect())->isNotEmpty()): ?>
    <div class="field">
        <label class="label">برچسب‌ها</label>
        <div class="checkbox-grid">
            <?php $__currentLoopData = $labels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <label class="checkbox-row">
                    <input type="checkbox" name="labels[]" value="<?php echo e($label->id); ?>" <?php if(in_array($label->id, $selectedLabels)): echo 'checked'; endif; ?>>
                    <span class="badge" style="background: <?php echo e($label->color); ?>1a; color: <?php echo e($label->color); ?>"><?php echo e($label->name); ?></span>
                </label>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
<?php endif; ?>

<?php if(($customers ?? collect())->isNotEmpty()): ?>
    <div class="field">
        <label class="label">مشتری مرتبط (اختیاری)</label>
        <select name="customer_id" class="select">
            <option value="">—</option>
            <?php $__currentLoopData = $customers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $customer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($customer->id); ?>" <?php if(($editTask->customer_id ?? null) === $customer->id): echo 'selected'; endif; ?>><?php echo e($customer->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
<?php endif; ?>

<?php if(! $editTask): ?>
    <div class="field">
        <label class="label">چک‌لیست اولیه (هر ردیف یک خط)</label>
        <textarea name="checklist[]" class="textarea" rows="2" placeholder="خط اول&#10;خط دوم"></textarea>
    </div>
<?php endif; ?>
<?php /**PATH /home/mbsjir/panel/resources/views/tasks/partials/form.blade.php ENDPATH**/ ?>