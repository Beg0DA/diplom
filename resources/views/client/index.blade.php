@extends('layouts/main_layout')

@section('content')
    <main class="container">
        {{-- Ваш существующий код профиля пользователя (имя, логин, аватар, уровень) --}}
        <h1 class="text-center mb-3 display-3" style="color: white;">Личный кабинет</h1>
        <p style="color: white;"><span class="fw-semibold">Имя: </span>{{ $user->name }}</p>
        <p style="color: white;"><span class="fw-semibold">Логин: </span>{{ $user->login }}</p>
        <p style="color: white;"><span class="fw-semibold">Email: </span>{{ $user->email }}</p>
        <p style="color: white;"><span class="fw-semibold">Аватар: </span>
            @if ($user->avatar != '')
                <img src="{{ asset('storage/' . $user->avatar) }}" width="300px" alt="Аватар"> {{-- Используйте asset() для правильного пути --}}
            @else
                Нет аватара
            @endif
        </p>
        @if ($user->level == '10')
            <p style="color: white;"><span class="fw-semibold">Вы администратор<a href="{{ route('admin.new_form') }}"
                        style="color: #eaf0f1; background: #6967da; border: 0px"
                        class="btn btn-primary rounded-pill mx-2 shadow-sm">Создать
                        голосование</a></p>
        @endif
        @if ($user->level > '0')
            <p style="color: white;"><span class="fw-semibold">У вас есть возможность создавать опросы<a
                        href="{{ route('client.new_form') }}" style="color: #eaf0f1; background: #6967da; border: 0px"
                        class="btn btn-primary rounded-pill mx-2 shadow-sm">Создать голосование</a></p>
        @endif
        <p style="color: white;"><span class="fw-semibold">Ваш уровень аккаунта:
                @if ($user->level == '1')
                    Базовый
                @elseif ($user->level == '2')
                    Расширенный
                @elseif ($user->level == '3')
                    Премиум
                @else
                    Обычный пользователь
                @endif
            </span></p>
        @if ($user->level < '3')
            <a href="{{ route('client.subscribe') }}" style="color: #eaf0f1; background: #6967da; border: 0px"
                class="btn btn-primary rounded-pill mx-2 shadow-sm">Повысьте уровень</a></p>
        @endif

        <div class="cards">
            <h2 class="text-center mb-3 display-5" style="color: white;">Ваше участие в голосованиях</h2>
            @if ($groupedVotes->count() > 0)
                {{-- Используем groupedVotes --}}
                <ul class="list-group">
                    @foreach ($groupedVotes as $formId => $formVotes)
                        <li class="list-group-item" style="background: #6967da85">
                            <p style="color: white;"><b>Опрос:</b> {{ $formVotes->first()->form->name }}</p>
                            <p style="color: white;"><b>Ваш выбор:</b>
                                @if ($formVotes->first()->form->question_type === 'checkbox')
                                    {{ $formVotes->pluck('choice.choice')->implode(', ') }}
                                @else
                                    {{-- Для radio --}}
                                    {{ $formVotes->first()->choice->choice }}
                                @endif
                            </p>
                        </li>
                    @endforeach
                </ul>
            @endif
            @if ($openAnswers->count() > 0)
                {{-- Используем openAnswers --}}
                <ul class="list-group">
                    @foreach ($openAnswers as $openAnswer)
                        <li class="list-group-item" style="background: #6967da85">
                            <p style="color: white;">
                                <b>Опрос:</b>
                                @if ($openAnswer->openQuestion && $openAnswer->openQuestion->form)
                                    {{ $openAnswer->openQuestion->form->name }}
                                @else
                                    Название опроса не найдено
                                @endif
                            </p>
                            <p style="color: white;">
                                <b>Вопрос:</b>
                                @if ($openAnswer->openQuestion)
                                    {{ $openAnswer->openQuestion->question }}
                                @else
                                    Текст вопроса не найден
                                @endif
                            </p>
                            <p style="color: white;"><b>Ваш ответ:</b> {{ $openAnswer->answer }}</p>
                        </li>
                    @endforeach
                </ul>
            @endif
        </div>
    </main>
@endsection
