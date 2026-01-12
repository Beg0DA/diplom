<head>
    <title>Регистрация</title>
</head>


<?php $__env->startSection('content'); ?>
    <div class="container p-3">
        <h1 class="text-center mb-3 display-3" style="color: white;">Регистрация</h1>
        <form action="<?php echo e(route('user.store')); ?>" method="post" class="m-auto" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <?php if($errors->any()): ?>
                <div class="bg-danger rounded p-3 text-white fs-5">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <p style="color: white;"><?php echo e($error); ?></p>
                        <br>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
            <div class="mb-3">
                <label for="name" class="form-label fs-5" style="color: white;">Имя</label>
                <input type="text" class="form-control shadow-sm  p-3 rounded-pill" id="name" name="name">
            </div>
            <div class="mb-3">
                <label for="login" class="form-label fs-5" style="color: white;">Логин</label>
                <input type="text" class="form-control shadow-sm  p-3 rounded-pill" id="login" name="login">
            </div>
            <div class="mb-3">
                <label for="email" class="form-label fs-5" style="color: white;">Адрес электронной почты</label>
                <input type="email" class="form-control shadow-sm  p-3 rounded-pill" id="email" name="email">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fs-5" style="color: white;">Пароль</label>
                <input type="password" class="form-control shadow-sm  p-3 rounded-pill" id="password" name="password">
            </div>
            <div class="form-group">
                <label for="avatar" class="form-label fs-5" style="color: white;">Аватар</label>
                <input type="file" name="avatar" id="avatar" class="form-control-file" style="color: white;">
            </div>
            <button type="submit" class="btn btn-outline-primary mb-3 mt-3 w-100 shadow-sm  p-3 fs-2 rounded-pill " style="color: #eaf0f1; background: #6967da; border: 0px">Зарегистрироваться</button>
        </form>
    </div>
    </body>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts/main_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\home\diplom\resources\views/user/reg.blade.php ENDPATH**/ ?>