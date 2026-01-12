

<?php $__env->startSection('content'); ?>
    <main class="container">
        
        <h1 class="text-center mb-3 display-3" style="color: white;">Личный кабинет</h1>
        <p style="color: white;"><span class="fw-semibold">Имя: </span><?php echo e($user->name); ?></p>
        <p style="color: white;"><span class="fw-semibold">Логин: </span><?php echo e($user->login); ?></p>
        <p style="color: white;"><span class="fw-semibold">Email: </span><?php echo e($user->email); ?></p>
        <p style="color: white;"><span class="fw-semibold">Аватар: </span>
            <?php if($user->avatar != ''): ?>
                <img src="<?php echo e(asset('storage/' . $user->avatar)); ?>" width="300px" alt="Аватар"> 
            <?php else: ?>
                Нет аватара
            <?php endif; ?>
        </p>
        <?php if($user->level == '10'): ?>
            <p style="color: white;"><span class="fw-semibold">Вы администратор<a href="<?php echo e(route('admin.new_form')); ?>"
                        style="color: #eaf0f1; background: #6967da; border: 0px"
                        class="btn btn-primary rounded-pill mx-2 shadow-sm">Создать
                        голосование</a></p>
        <?php endif; ?>
        <?php if($user->level > '0'): ?>
            <p style="color: white;"><span class="fw-semibold">У вас есть возможность создавать опросы<a
                        href="<?php echo e(route('client.new_form')); ?>" style="color: #eaf0f1; background: #6967da; border: 0px"
                        class="btn btn-primary rounded-pill mx-2 shadow-sm">Создать голосование</a></p>
        <?php endif; ?>
        <p style="color: white;"><span class="fw-semibold">Ваш уровень аккаунта:
                <?php if($user->level == '1'): ?>
                    Базовый
                <?php elseif($user->level == '2'): ?>
                    Расширенный
                <?php elseif($user->level == '3'): ?>
                    Премиум
                <?php else: ?>
                    Обычный пользователь
                <?php endif; ?>
            </span></p>
        <?php if($user->level < '3'): ?>
            <a href="<?php echo e(route('client.subscribe')); ?>" style="color: #eaf0f1; background: #6967da; border: 0px"
                class="btn btn-primary rounded-pill mx-2 shadow-sm">Повысьте уровень</a></p>
        <?php endif; ?>

        <div class="cards">
            <h2 class="text-center mb-3 display-5" style="color: white;">Ваше участие в голосованиях</h2>
            <?php if($groupedVotes->count() > 0): ?>
                
                <ul class="list-group">
                    <?php $__currentLoopData = $groupedVotes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $formId => $formVotes): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="list-group-item" style="background: #6967da85">
                            <p style="color: white;"><b>Опрос:</b> <?php echo e($formVotes->first()->form->name); ?></p>
                            <p style="color: white;"><b>Ваш выбор:</b>
                                <?php if($formVotes->first()->form->question_type === 'checkbox'): ?>
                                    <?php echo e($formVotes->pluck('choice.choice')->implode(', ')); ?>

                                <?php else: ?>
                                    
                                    <?php echo e($formVotes->first()->choice->choice); ?>

                                <?php endif; ?>
                            </p>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
            <?php if($openAnswers->count() > 0): ?>
                
                <ul class="list-group">
                    <?php $__currentLoopData = $openAnswers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $openAnswer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li class="list-group-item" style="background: #6967da85">
                            <p style="color: white;">
                                <b>Опрос:</b>
                                <?php if($openAnswer->openQuestion && $openAnswer->openQuestion->form): ?>
                                    <?php echo e($openAnswer->openQuestion->form->name); ?>

                                <?php else: ?>
                                    Название опроса не найдено
                                <?php endif; ?>
                            </p>
                            <p style="color: white;">
                                <b>Вопрос:</b>
                                <?php if($openAnswer->openQuestion): ?>
                                    <?php echo e($openAnswer->openQuestion->question); ?>

                                <?php else: ?>
                                    Текст вопроса не найден
                                <?php endif; ?>
                            </p>
                            <p style="color: white;"><b>Ваш ответ:</b> <?php echo e($openAnswer->answer); ?></p>
                        </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            <?php endif; ?>
        </div>
    </main>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts/main_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\home\diplom\resources\views/client/index.blade.php ENDPATH**/ ?>