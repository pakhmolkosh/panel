
<?php
    $formProject = $formProject ?? null;
    $formMembers = $formProject?->members->pluck('users.id')->all() ?? [];
    $workspaceMembers = $workspaceMembers ?? ($members ?? collect());
?>

<div class="field">
    <label class="label">نام پروژه</label>
    <input type="text" name="name" class="input" value="<?php echo e($formProject->name ?? old('name')); ?>" required maxlength="120">
</div>

<div class="field">
    <label class="label">توضیحات</label>
    <textarea name="description" class="textarea" rows="3" maxlength="5000"><?php echo e($formProject->description ?? old('description')); ?></textarea>
</div>

<div class="field-row">
    <div class="field">
        <label class="label">رنگ پروژه</label>
        <input type="color" name="color" class="color-input" value="<?php echo e($formProject->color ?? '#2563eb'); ?>">
    </div>
    <div class="field">
        <label class="label">مهلت کل پروژه (شمسی)</label>
        <input type="text" name="deadline_j" class="input ltr-input" placeholder="۱۴۰۵/۰۹/۰۱"
               value="<?php echo e($formProject?->deadline ? jdate($formProject->deadline) : old('deadline_j')); ?>" dir="ltr">
        <div class="hint">مثال: 1405/09/01</div>
    </div>
</div>

<div class="field">
    <label class="label">اعضای پروژه</label>
    <div class="checkbox-grid">
        <?php $__currentLoopData = $workspaceMembers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $wm): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php $in = in_array($wm->id, $formMembers); ?>
            <?php if (! ($formProject && $wm->id === $formProject->created_by)): ?>
                <label class="checkbox-row">
                    <input type="checkbox" name="members[]" value="<?php echo e($wm->id); ?>" <?php echo e($in ? 'checked' : ''); ?>>
                    <span class="avatar avatar-xs" style="background: <?php echo e($wm->avatar_color); ?>"><?php echo e($wm->initials()); ?></span>
                    <?php echo e($wm->name); ?>

                </label>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($formProject): ?>
        <div class="hint">سازندهٔ پروژه همیشه عضو و مدیر پروژه است.</div>
    <?php endif; ?>
</div>
<?php /**PATH /home/mbsjir/panel/resources/views/projects/partials/project-form.blade.php ENDPATH**/ ?>