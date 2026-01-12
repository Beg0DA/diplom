

<?php $__env->startSection('content'); ?>
    <input type="text" name="search" style="color: #1AA7EC; opacity: 0.7;"
           class="form-control shadow-sm my-4 p-2 rounded-pill" placeholder="Поиск по названию...">

    <?php $__currentLoopData = $activePolls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $form): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="poll-container mb-4 p-3 rounded shadow" style="background-color: rgba(255, 255, 255, 0.1);">
            <h2 style="color: white;"><?php echo e($form->name); ?></h2>

            <?php if($form->image != ''): ?>
                <img src="<?php echo e(asset('storage/' . $form->image)); ?>" width="300px" alt="Изображение к опросу"
                     class="img-fluid mb-3 rounded">
            <?php endif; ?>

            <?php if($form->status === 'active'): ?>
                
                <?php if($form->question_type === 'open_text'): ?>
                    
                    <?php if(!Auth::user()->hasAnsweredOpenQuestion($form)): ?> 
                        <form action="<?php echo e(route('polls.submit_open_answer', $form)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <div class="mb-3">
                                <label for="open_answer_text" class="form-label fs-5" style="color: white;">
                                    <?php if($form->openQuestion): ?>
                                        <?php echo e($form->openQuestion->question); ?>

                                    <?php else: ?>
                                        Текст вопроса не найден.
                                    <?php endif; ?>
                                </label>
                                <textarea class="form-control" id="open_answer_text" name="answer_text" rows="3" required></textarea>
                            </div>
                            <button type="submit" style="color: #eaf0f1; background: #6967da; border: 0px"
                                    class="btn btn-primary rounded-pill shadow-sm my-3">Ответить
                            </button>
                        </form>
                    <?php else: ?>
                        <p style="color: white;">Вы уже ответили на этот вопрос.</p>
                    <?php endif; ?>
                <?php else: ?>
                    
                    <?php if(!Auth::user()->hasVoted($form)): ?>
                        <form action="<?php echo e(route('polls.vote', $form)); ?>" method="POST">
                            <?php echo csrf_field(); ?>
                            <?php $__currentLoopData = $form->choices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $choice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="form-check mb-2">
                                    <?php if($form->question_type === 'radio'): ?>
                                        <input type="radio" class="form-check-input" name="choice"
                                               value="<?php echo e($choice->id); ?>" id="choice_<?php echo e($choice->id); ?>" required>
                                    <?php elseif($form->question_type === 'checkbox'): ?>
                                        <input type="checkbox" class="form-check-input" name="answers[]"
                                               value="<?php echo e($choice->id); ?>" id="choice_<?php echo e($choice->id); ?>">
                                    <?php endif; ?>
                                    <label style="color: white;" class="form-check-label"
                                           for="choice_<?php echo e($choice->id); ?>"><?php echo e($choice->choice); ?></label>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <button type="submit" style="color: #eaf0f1; background: #6967da; border: 0px"
                                    class="btn btn-primary rounded-pill shadow-sm my-3">Проголосовать
                            </button>
                        </form>
                    <?php else: ?>
                        <p style="color: white;">Вы уже голосовали в этом опросе.</p>
                    <?php endif; ?>
                <?php endif; ?>
                
                <?php if(Auth::user()->isAdmin()): ?>
                    <form action="<?php echo e(route('admin.form_finish', $form->id)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <button type="submit" style="color: #eaf0f1; background: #6967da; border: 0px"
                                class="btn btn-primary rounded-pill shadow-sm my-1">Завершить голосование
                        </button>
                    </form>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    <h2 class="mt-5" style="color: white;">Завершенные опросы</h2>
    <?php $__currentLoopData = $finishedPolls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $form): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="poll-container mb-4 p-3 rounded shadow" style="background-color: rgba(255, 255, 255, 0.1);">
            <h2 style="color: white;"><?php echo e($form->name); ?></h2>
            <?php if($form->image != ''): ?> 
                <img src="<?php echo e(asset('storage/' . $form->image)); ?>" alt="Изображение к опросу"
                     class="img-fluid mb-3 rounded">
            <?php endif; ?>

            <?php if($form->status === 'finished'): ?>
                <h3 style="color: white;">Результаты:</h3>
                
                <?php if($form->question_type === 'open_text'): ?>
                    <?php if($form->openQuestion && $form->openQuestion->answers->isNotEmpty()): ?>
                        <h4 style="color: white;">Ответы:</h4>
                        <ul class="list-group">
                            <?php $__currentLoopData = $form->openQuestion->answers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $answer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li class="list-group-item" style="background-color: rgba(255, 255, 255, 0.05); color: white;">
                                    <?php echo e($answer->answer); ?> (от: <?php echo e($answer->user->name ?? 'Неизвестный'); ?>)
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php else: ?>
                        <p style="color: white;">Ответов на этот открытый вопрос пока нет.</p>
                    <?php endif; ?>
                <?php else: ?>
                    
                    <?php if(Auth::user()->level == 2): ?> 
                        <?php
                            $totalVotes = $form->votes()->count(); // Предполагаем, что Votes связаны с Form через Choices
                        ?>
                        <?php if($totalVotes > 0): ?>
                            <?php $__currentLoopData = $form->choices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $choice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $voteCount = $choice->votes()->count();
                                    $percentage = ($totalVotes > 0) ? ($voteCount / $totalVotes) * 100 : 0;
                                ?>
                                <div class="mb-3">
                                    <div style="color: white;"><?php echo e($choice->choice); ?>

                                        - <?php echo e($voteCount); ?> <?php echo e(trans_choice('голос|голоса|голосов', $voteCount, [], 'ru')); ?></div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar"
                                             style="width: <?php echo e($percentage); ?>%; background-color: #6967da;"
                                             aria-valuenow="<?php echo e($percentage); ?>" aria-valuemin="0"
                                             aria-valuemax="100">
                                            <?php echo e(number_format($percentage, 2)); ?>%
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php else: ?>
                            <p style="color: white;">Опросов еще не было.</p>
                        <?php endif; ?>
                    <?php elseif(Auth::user()->level == 3): ?> 
                        <div class="chart-container" style="width:100%; height:400px;">
                            <canvas id="pollChart<?php echo e($form->id); ?>"></canvas>
                        </div>
                        <button id="exportChart<?php echo e($form->id); ?>" class="btn btn-primary mt-3">Экспорт графика</button>
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const ctx = document.getElementById('pollChart<?php echo e($form->id); ?>').getContext('2d');
                                const exportButton = document.getElementById('exportChart<?php echo e($form->id); ?>');

                                const labels = <?php echo json_encode($form->choices->pluck('choice'), 15, 512) ?>;
                                const data = <?php echo json_encode($form->choices->map(function ($choice) {
                                    return $choice->votes->count();
                                }), 15, 512) ?>;
                                const totalVotes = <?php echo e($form->votes()->count()); ?>;

                                const percentages = data.map(value => totalVotes > 0 ? (value / totalVotes) * 100 : 0);

                                const pollChart = new Chart(ctx, {
                                    type: 'pie',
                                    data: {
                                        labels: labels,
                                        datasets: [{
                                            label: 'Результаты',
                                            data: data,
                                            backgroundColor: [
                                                'rgba(255, 99, 132, 0.6)',
                                                'rgba(54, 162, 235, 0.6)',
                                                'rgba(255, 206, 86, 0.6)',
                                                'rgba(75, 192, 192, 0.6)',
                                                'rgba(153, 102, 255, 0.6)',
                                                'rgba(255, 159, 64, 0.6)'
                                            ],
                                            borderColor: [
                                                'rgba(255, 99, 132, 1)',
                                                'rgba(54, 162, 235, 1)',
                                                'rgba(255, 206, 86, 1)',
                                                'rgba(75, 192, 192, 1)',
                                                'rgba(153, 102, 255, 1)',
                                                'rgba(255, 159, 64, 1)'
                                            ],
                                            borderWidth: 1
                                        }]
                                    },
                                    options: {
                                        responsive: true,
                                        plugins: {
                                            legend: {
                                                position: 'top',
                                                labels: {
                                                    color: 'white'
                                                }
                                            },
                                            tooltip: {
                                                callbacks: {
                                                    label: function (context) {
                                                        let label = context.label || '';
                                                        if (label) {
                                                            label += ': ';
                                                        }
                                                        const value = context.formattedValue;
                                                        const percentage = percentages[context.dataIndex];
                                                        return label + value + ' (' + percentage.toFixed(2) + '%)';
                                                    }
                                                },
                                                titleColor: 'white',
                                                bodyColor: 'white',
                                                footerColor: 'white',
                                                backgroundColor: '#4a5568'
                                            }
                                        }
                                    }
                                });

                                exportButton.addEventListener('click', function () {
                                    const link = document.createElement('a');
                                    link.download = 'pollChart<?php echo e($form->id); ?>.png';
                                    link.href = pollChart.toBase64Image();
                                    link.click();
                                });
                            });
                        </script>
                    <?php else: ?> 
                        <ul>
                            <?php $__currentLoopData = $form->choices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $choice): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li style="color: white;"><?php echo e($choice->choice); ?> - <?php echo e($choice->votes->count()); ?>

                                    <?php
                                        $voteCount = $choice->votes->count();
                                    ?>
                                    <?php if($voteCount % 10 == 1 && $voteCount % 100 != 11): ?>
                                        голос
                                    <?php elseif(in_array($voteCount % 10, [2, 3, 4]) && !in_array($voteCount % 100, [12, 13, 14])): ?>
                                        голоса
                                    <?php else: ?>
                                        голосов
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    <?php endif; ?>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts/main_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\home\diplom\resources\views/client/forms.blade.php ENDPATH**/ ?>