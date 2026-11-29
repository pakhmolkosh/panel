
<?php $editCustomer = $editCustomer ?? null; ?>

<div class="field">
    <label class="label">نام مشتری</label>
    <input type="text" name="name" class="input" value="<?php echo e($editCustomer->name ?? old('name')); ?>" required maxlength="120">
</div>

<div class="field-row">
    <div class="field">
        <label class="label">شرکت</label>
        <input type="text" name="company" class="input" value="<?php echo e($editCustomer->company ?? old('company')); ?>" maxlength="120">
    </div>
    <div class="field">
        <label class="label">تلفن</label>
        <input type="tel" name="phone" class="input ltr-input" value="<?php echo e($editCustomer->phone ?? old('phone')); ?>" maxlength="30" dir="ltr">
    </div>
</div>

<div class="field-row">
    <div class="field">
        <label class="label">ایمیل</label>
        <input type="email" name="email" class="input ltr-input" value="<?php echo e($editCustomer->email ?? old('email')); ?>" maxlength="190" dir="ltr">
    </div>
    <div class="field">
        <label class="label">گروه</label>
        <select name="group_id" class="select">
            <option value="">—</option>
            <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <option value="<?php echo e($group->id); ?>" <?php if(($editCustomer->group_id ?? null) === $group->id): echo 'selected'; endif; ?>><?php echo e($group->name); ?></option>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
    </div>
</div>

<div class="field">
    <label class="label">مسئول پرونده</label>
    <select name="owner_user_id" class="select">
        <?php $__currentLoopData = $members; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $member): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($member->id); ?>" <?php if(($editCustomer->owner_user_id ?? auth()->id()) === $member->id): echo 'selected'; endif; ?>><?php echo e($member->name); ?></option>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>
</div>

<div class="field">
    <label class="label">آدرس</label>
    <input type="text" name="address" class="input" value="<?php echo e($editCustomer->address ?? old('address')); ?>" maxlength="1000">
</div>

<div class="field">
    <label class="label">یادداشت‌ها</label>
    <textarea name="notes" class="textarea" rows="3" maxlength="3000"><?php echo e($editCustomer->notes ?? old('notes')); ?></textarea>
</div>
<?php /**PATH /home/mbsjir/panel/resources/views/crm/partials/customer-form.blade.php ENDPATH**/ ?>