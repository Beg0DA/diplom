@extends('layouts/main_layout')

@section('content')
    <input type="text" name="search" style="color: #1AA7EC; opacity: 0.7;"
           class="form-control shadow-sm my-4 p-2 rounded-pill" placeholder="Поиск по названию...">

    @foreach ($activePolls as $form)
        <div class="poll-container mb-4 p-3 rounded shadow" style="background-color: rgba(255, 255, 255, 0.1);">
            <h2 style="color: white;">{{ $form->name }}</h2>

            @if ($form->image != '')
                <img src="{{ asset('storage/' . $form->image) }}" width="300px" alt="Изображение к опросу"
                     class="img-fluid mb-3 rounded">
            @endif

            @if ($form->status === 'active')
                {{-- Разделение логики для голосования по типам опросов --}}
                @if ($form->question_type === 'open_text')
                    {{-- Открытый вопрос --}}
                    @if (!Auth::user()->hasAnsweredOpenQuestion($form)) {{-- Предполагаем новый метод для проверки ответа --}}
                        <form action="{{ route('polls.submit_open_answer', $form) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label for="open_answer_text" class="form-label fs-5" style="color: white;">
                                    @if($form->openQuestion)
                                        {{ $form->openQuestion->question }}
                                    @else
                                        Текст вопроса не найден.
                                    @endif
                                </label>
                                <textarea class="form-control" id="open_answer_text" name="answer_text" rows="3" required></textarea>
                            </div>
                            <button type="submit" style="color: #eaf0f1; background: #6967da; border: 0px"
                                    class="btn btn-primary rounded-pill shadow-sm my-3">Ответить
                            </button>
                        </form>
                    @else
                        <p style="color: white;">Вы уже ответили на этот вопрос.</p>
                    @endif
                @else
                    {{-- Обычные вопросы (радио/чекбокс) --}}
                    @if (!Auth::user()->hasVoted($form))
                        <form action="{{ route('polls.vote', $form) }}" method="POST">
                            @csrf
                            @foreach ($form->choices as $choice)
                                <div class="form-check mb-2">
                                    @if ($form->question_type === 'radio')
                                        <input type="radio" class="form-check-input" name="choice"
                                               value="{{ $choice->id }}" id="choice_{{ $choice->id }}" required>
                                    @elseif ($form->question_type === 'checkbox')
                                        <input type="checkbox" class="form-check-input" name="answers[]"
                                               value="{{ $choice->id }}" id="choice_{{ $choice->id }}">
                                    @endif
                                    <label style="color: white;" class="form-check-label"
                                           for="choice_{{ $choice->id }}">{{ $choice->choice }}</label>
                                </div>
                            @endforeach
                            <button type="submit" style="color: #eaf0f1; background: #6967da; border: 0px"
                                    class="btn btn-primary rounded-pill shadow-sm my-3">Проголосовать
                            </button>
                        </form>
                    @else
                        <p style="color: white;">Вы уже голосовали в этом опросе.</p>
                    @endif
                @endif
                {{-- Управление завершением опроса для админа --}}
                @if (Auth::user()->isAdmin())
                    <form action="{{ route('admin.form_finish', $form->id) }}" method="POST">
                        @csrf
                        <button type="submit" style="color: #eaf0f1; background: #6967da; border: 0px"
                                class="btn btn-primary rounded-pill shadow-sm my-1">Завершить голосование
                        </button>
                    </form>
                @endif
            @endif
        </div>
    @endforeach

    <h2 class="mt-5" style="color: white;">Завершенные опросы</h2>
    @foreach ($finishedPolls as $form)
        <div class="poll-container mb-4 p-3 rounded shadow" style="background-color: rgba(255, 255, 255, 0.1);">
            <h2 style="color: white;">{{ $form->name }}</h2>
            @if ($form->image != '') {{-- Используем $form->image, т.к. в предыдущем контроллере сохраняли в это поле --}}
                <img src="{{ asset('storage/' . $form->image) }}" alt="Изображение к опросу"
                     class="img-fluid mb-3 rounded">
            @endif

            @if ($form->status === 'finished')
                <h3 style="color: white;">Результаты:</h3>
                {{-- Отображение результатов в зависимости от типа опроса --}}
                @if ($form->question_type === 'open_text')
                    @if ($form->openQuestion && $form->openQuestion->answers->isNotEmpty())
                        <h4 style="color: white;">Ответы:</h4>
                        <ul class="list-group">
                            @foreach ($form->openQuestion->answers as $answer)
                                <li class="list-group-item" style="background-color: rgba(255, 255, 255, 0.05); color: white;">
                                    {{ $answer->answer }} (от: {{ $answer->user->name ?? 'Неизвестный' }})
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p style="color: white;">Ответов на этот открытый вопрос пока нет.</p>
                    @endif
                @else
                    {{-- Результаты для обычных опросов --}}
                    @if (Auth::user()->level == 2) {{-- Если уровень 2, показываем проценты --}}
                        @php
                            $totalVotes = $form->votes()->count(); // Предполагаем, что Votes связаны с Form через Choices
                        @endphp
                        @if ($totalVotes > 0)
                            @foreach ($form->choices as $choice)
                                @php
                                    $voteCount = $choice->votes()->count();
                                    $percentage = ($totalVotes > 0) ? ($voteCount / $totalVotes) * 100 : 0;
                                @endphp
                                <div class="mb-3">
                                    <div style="color: white;">{{ $choice->choice }}
                                        - {{ $voteCount }} {{ trans_choice('голос|голоса|голосов', $voteCount, [], 'ru') }}</div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar"
                                             style="width: {{ $percentage }}%; background-color: #6967da;"
                                             aria-valuenow="{{ $percentage }}" aria-valuemin="0"
                                             aria-valuemax="100">
                                            {{ number_format($percentage, 2) }}%
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <p style="color: white;">Опросов еще не было.</p>
                        @endif
                    @elseif (Auth::user()->level == 3) {{-- Если уровень 3, показываем график --}}
                        <div class="chart-container" style="width:100%; height:400px;">
                            <canvas id="pollChart{{ $form->id }}"></canvas>
                        </div>
                        <button id="exportChart{{ $form->id }}" class="btn btn-primary mt-3">Экспорт графика</button>
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const ctx = document.getElementById('pollChart{{ $form->id }}').getContext('2d');
                                const exportButton = document.getElementById('exportChart{{ $form->id }}');

                                const labels = @json($form->choices->pluck('choice'));
                                const data = @json($form->choices->map(function ($choice) {
                                    return $choice->votes->count();
                                }));
                                const totalVotes = {{ $form->votes()->count() }};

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
                                    link.download = 'pollChart{{ $form->id }}.png';
                                    link.href = pollChart.toBase64Image();
                                    link.click();
                                });
                            });
                        </script>
                    @else {{-- Если уровень не 2 и не 3, показываем простой список --}}
                        <ul>
                            @foreach ($form->choices as $choice)
                                <li style="color: white;">{{ $choice->choice }} - {{ $choice->votes->count() }}
                                    @php
                                        $voteCount = $choice->votes->count();
                                    @endphp
                                    @if ($voteCount % 10 == 1 && $voteCount % 100 != 11)
                                        голос
                                    @elseif (in_array($voteCount % 10, [2, 3, 4]) && !in_array($voteCount % 100, [12, 13, 14]))
                                        голоса
                                    @else
                                        голосов
                                    @endif
                                </li>
                            @endforeach
                        </ul>
                    @endif
                @endif
            @endif
        </div>
    @endforeach
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection