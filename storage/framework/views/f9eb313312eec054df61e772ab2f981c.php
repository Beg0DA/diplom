

<?php $__env->startSection('content'); ?>
    <h1 class="text-center mb-3 display-3" style="color: white;">Создать новый опрос</h1>

    <form method="post" action="<?php echo e(route('client.form_create')); ?>" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <div class="mb-3">
            <label for="form_name" class="form-label fs-5" style="color: white;">Название опроса:</label>
            <input type="text" class="form-control" id="form_name" name="form_name" required>
        </div>

        <?php
            // Проверим, что $user->level - это число, или получим его из отношения, если это объект.
            // Используем оператор объединения с null, если $user->level не определен или не является числом.
            $userLevel = is_numeric($user->level) ? $user->level : $user->currentSubscriptionLevel->id ?? 0;
        ?>

        <div class="mb-3">
            <label for="question_type" class="form-label fs-5" style="color: white;">Тип опроса:</label>
            
            <select class="form-select" id="question_type" name="question_type" onchange="updateQuestionInputs()">
                <option value="radio">Одиночный выбор</option>
                <option value="checkbox">Множественный выбор</option>
                
                <?php if($userLevel >= 3): ?>
                    <option value="open_text">Открытый вопрос</option> 
                <?php endif; ?>
            </select>
        </div>

        <?php if($userLevel >= 2): ?>
            
            <div class="mb-3">
                <label for="image" class="form-label fs-5" style="color: white;">Изображение к опросу (не
                    обязательно):</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
            </div>
        <?php endif; ?>

        
        <div id="choices-section">
            <label class="form-label fs-5" style="color: white;">Варианты ответа (добавьте больше если требуется):</label>
            <div id="choices-container" class="mb-3">
                <div class="mb-2" id="choice-1">
                    <div class="d-flex align-items-center gap-2">
                        <input type="text" class="form-control" name="choices[]" required>
                        <button type="button" style="color: #eaf0f1; background: #6967da; border: 0px"
                            class="btn btn-primary rounded-pill shadow-sm" onclick="removeChoice('choice-1')">🗑️</button>
                    </div>
                </div>
                <div class="mb-2" id="choice-2">
                    <div class="d-flex align-items-center gap-2">
                        <input type="text" class="form-control" name="choices[]">
                        <button type="button" style="color: #eaf0f1; background: #6967da; border: 0px"
                            class="btn btn-primary rounded-pill shadow-sm" onclick="removeChoice('choice-2')">🗑️</button>
                    </div>
                </div>
            </div>
            <button type="button" style="color: #eaf0f1; background: #6967da; border: 0px"
                class="btn btn-secondary mb-3 mt-2 w-100 shadow-sm p-1 fs-3 rounded-pill" onclick="addChoice()">Добавить
                вариант</button>
        </div>

        
        <div id="open-question-text-section" style="display: none;">
            <div class="mb-3">
                <label for="open_question_text" class="form-label fs-5" style="color: white;">Текст открытого
                    вопроса:</label>
                <textarea class="form-control" id="open_question_text" name="open_question_text" rows="3"></textarea>
            </div>
        </div>

        <br><br>

        <button type="submit" name="submit" style="color: #eaf0f1; background: #6967da; border: 0px"
            class="btn btn-outline-primary mb-3 mt-2 w-100 shadow-sm p-1 fs-3 rounded-pill ">Создать голосование</button>
    </form>

    <script>
        let i = 3;

        function addChoice() {
            const container = document.getElementById("choices-container");
            const choiceDiv = document.createElement("div");
            choiceDiv.classList.add("mb-2");
            choiceDiv.id = `choice-${i}`;
            const flexWrapper = document.createElement("div");
            flexWrapper.classList.add("d-flex", "align-items-center", "gap-2");
            const input = document.createElement("input");
            input.type = "text";
            input.classList.add("form-control");
            input.name = "choices[]";
            input.required = true;
            const button = document.createElement("button");
            button.type = "button";
            button.classList.add("btn", "btn-primary", "rounded-pill", "shadow-sm");
            button.style.color = "#eaf0f1";
            button.style.background = "#6967da";
            button.style.border = "0px";
            button.textContent = "🗑️";
            button.onclick = function() {
                removeChoice(choiceDiv.id);
            };
            flexWrapper.appendChild(input);
            flexWrapper.appendChild(button);
            choiceDiv.appendChild(flexWrapper);
            container.appendChild(choiceDiv);
            i++;
        }

        function removeChoice(id) {
            document.getElementById(id).remove();
            const choicesContainer = document.getElementById("choices-container");
            // Если удалили все, и тип не 'open_text', убедимся, что есть хотя бы один обязательный вариант
            if (choicesContainer.children.length === 0 && document.getElementById("question_type").value !== 'open_text') {
                addChoice();
                choicesContainer.querySelector('input[name="choices[]"]').required = true;
            }
        }

        function updateQuestionInputs() {
            const questionType = document.getElementById("question_type").value;
            const choicesSection = document.getElementById("choices-section");
            const openQuestionTextSection = document.getElementById("open-question-text-section");
            const openQuestionTextInput = document.getElementById("open_question_text");
            const choicesContainer = document.getElementById("choices-container");

            if (questionType === "open_text") {
                // Скрываем секцию вариантов ответа
                choicesSection.style.display = 'none';
                // Делаем все поля choices[] необязательными и очищаем их
                Array.from(choicesContainer.querySelectorAll('input[name="choices[]"]')).forEach(input => {
                    input.required = false;
                    input.value = '';
                });

                // Показываем секцию открытого вопроса и делаем поле обязательным
                openQuestionTextSection.style.display = 'block';
                openQuestionTextInput.required = true;

            } else {
                // Показываем секцию вариантов ответа
                choicesSection.style.display = 'block';

                // Скрываем секцию открытого вопроса и делаем поле необязательным
                openQuestionTextSection.style.display = 'none';
                openQuestionTextInput.required = false;
                openQuestionTextInput.value = '';

                // Если вариантов нет (т.е. был открытый вопрос), добавляем два по умолчанию
                if (choicesContainer.children.length === 0) {
                    i = 1; // Сброс счетчика для корректных ID
                    addChoice(); // Добавляем первый вариант
                    addChoice(); // Добавляем второй вариант
                }
                // Устанавливаем все поля choices[] обязательными
                Array.from(choicesContainer.querySelectorAll('input[name="choices[]"]')).forEach(input => {
                    input.required = true;
                });
            }
        }

        document.addEventListener('DOMContentLoaded', updateQuestionInputs);
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts/main_layout', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH D:\OSPanel\home\diplom\resources\views/client/new_form.blade.php ENDPATH**/ ?>