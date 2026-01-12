<head>
    <title>Логин</title>
</head>


<?php $__env->startSection('content'); ?>
    <div class="container p-3">
        <h1 class="text-center mb-3 display-3" style="color: white;">Вход</h1>
        <form action="<?php echo e(route('auth')); ?>" method="POST" class="m-auto">
            <?php echo csrf_field(); ?>
            <div class="mb-3">
                <?php if($errors->any()): ?>
                    <div class="p-3">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <p style="color: rgb(255, 61, 119);"><?php echo e($error); ?></p>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="mb-3">
                <label for="login" class="form-label fs-5" style="color: white;">Логин</label>
                <input type="text" class="form-control shadow-sm  p-3 rounded-pill" id="login" name="login">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fs-5" style="color: white;">Пароль</label>
                <input type="password" class="form-control shadow-sm  p-3 rounded-pill" id="password" name="password">
            </div>
            <button type="submit" style="color: #eaf0f1; background: #6967da; border: 0px"
                class="btn btn-primary w-100 p-3 fs-2 rounded-pill shadow-sm"> Войти</button>

        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts/main_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\home\diplom\resources\views/user/login.blade.php ENDPATH**/ ?>