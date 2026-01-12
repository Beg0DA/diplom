

<?php $__env->startSection('content'); ?>
    <div class="d-flex justify-content-center align-items-center" style="height: calc(100vh - 200px);">
        <div class="text-center px-3">
            <h1 style="color: white">Создавайте и проводите онлайн-опросы легко и быстро</h1>
            <p class="lead" style="color: white">
                Наша платформа предоставляет все необходимые инструменты для создания
                профессиональных опросов, сбора данных и анализа результатов. Начните бесплатно уже сегодня!
            </p>
            <p class="lead" style="color: white">
                По всем вопросам и заявкам на создание голосования обращайтесь на почту: qandahub@mail.ru
            </p>
            <p class="lead">
                <a href="<?php echo e(route('login')); ?>"
                   style="color: #eaf0f1; background: #6967da; border: 0px"
                   class="btn btn-outline-primary opacity fs-2 my-3 shadow-sm p-3 px-5 rounded-pill">
                    Перейти к голосованиям
                </a>
            </p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts/main_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\home\diplom\resources\views/main.blade.php ENDPATH**/ ?>