
<div class="toast-stack" id="toastStack" aria-live="polite">
    <?php if(session('success')): ?>
        <div class="toast toast-success" data-autohide="1"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('reset_password')): ?>
        <div class="toast toast-warning" data-nohide="1">
            رمز جدید برای <?php echo e(session('reset_user')); ?>:
            <strong class="ltr-inline"><?php echo e(session('reset_password')); ?></strong>
            <button type="button" class="toast-copy" onclick="navigator.clipboard.writeText('<?php echo e(session('reset_password')); ?>')">کپی</button>
        </div>
    <?php endif; ?>
    <?php if($errors->any()): ?>
        <div class="toast toast-danger" data-autohide="1">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php echo e($error); ?><br>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH /home/mbsjir/panel/resources/views/components/flash.blade.php ENDPATH**/ ?>