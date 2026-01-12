@extends('layouts/main_layout')

@section('content')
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
                <a href="{{ route('login') }}"
                   style="color: #eaf0f1; background: #6967da; border: 0px"
                   class="btn btn-outline-primary opacity fs-2 my-3 shadow-sm p-3 px-5 rounded-pill">
                    Перейти к голосованиям
                </a>
            </p>
        </div>
    </div>
@endsection
