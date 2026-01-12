@extends('layouts/main_layout')

@section('content')
    <main class="container">
        <h1 class="text-center mb-4 display-3" style="color: white;">Выберите подписку</h1>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row justify-content-center">

            <div class="col-md-4 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title text-center" style="color: #1AA7EC;">Базовый</h5>
                            <h6 class="card-subtitle mb-2 text-muted text-center">1000 руб./месяц</h6>
                            <ul class="list-unstyled mt-3">
                                <li><i class="bi bi-check-circle-fill text-success"></i>Создание опросов с одним вариантом
                                    ответа</li>
                                <li><i class="bi bi-check-circle-fill text-success"></i>Техническая поддержка по электронной
                                    почте</li>
                            </ul>
                        </div>
                        @if ($user->level == 1)
                            <div class="text-center">
                                <span class="badge p-2 col-5 bg-success">Текущая подписка</span>
                            </div>
                        @elseif ($user->level > 1)
                            <div class="text-center">
                                <span class="badge p-2 col-5 bg-secondary">Подписка выше</span>
                            </div>
                        @else
                            <form action="{{ route('request.upgrade') }}" method="POST"
                                class="d-flex justify-content-center">
                                @csrf
                                <input type="hidden" name="level_id"
                                    value="{{ \App\Models\Level::where('name', 'Базовый')->first()->id ?? '' }}">
                                <button type="submit" style="color: #eaf0f1; background: #6967da; border: 0px"
                                    class="btn p-2 col-5 btn-primary rounded-pill shadow-sm">Выбрать
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title text-center" style="color: #1AA7EC;">Расширенный</h5>
                            <h6 class="card-subtitle mb-2 text-muted text-center">1500 руб./месяц</h6>
                            <ul class="list-unstyled mt-3">
                                <li><i class="bi bi-check-circle-fill text-success"></i>Все возможности "Базового" плана
                                </li>
                                <li><i class="bi bi-check-circle-fill text-success"></i>Создание опросов с несколькими
                                    вариантами ответа</li>
                                <li><i class="bi bi-check-circle-fill text-success"></i>Возможность добавления изображений в
                                    опросы (для большего понимания тематики опроса)</li>
                                <li><i class="bi bi-check-circle-fill text-success"></i>Наглядная статистика в голосованиях
                                </li>
                                <li><i class="bi bi-check-circle-fill text-success"></i>Приоритетная техническая поддержка
                                </li>
                            </ul>
                        </div>
                        @if ($user->level == 2)
                            <div class="text-center">
                                <span class="badge p-2 col-5 bg-success">Текущая подписка</span>
                            </div>
                        @elseif ($user->level > 2)
                            <div class="text-center">
                                <span class="badge p-2 col-5 bg-secondary">Подписка выше</span>
                            </div>
                        @else
                            <form action="{{ route('request.upgrade') }}" method="POST"
                                class="d-flex justify-content-center">
                                @csrf
                                <input type="hidden" name="level_id"
                                    value="{{ \App\Models\Level::where('name', 'Расширенный')->first()->id ?? '' }}">
                                <button type="submit" style="color: #eaf0f1; background: #6967da; border: 0px"
                                    class="btn p-2 col-5 btn-primary rounded-pill shadow-sm">Выбрать
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <h5 class="card-title text-center" style="color: #1AA7EC;">Премиум</h5>
                            <h6 class="card-subtitle mb-2 text-muted text-center">3000 руб./месяц</h6>
                            <ul class="list-unstyled mt-3">
                                <li><i class="bi bi-check-circle-fill text-success"></i>Все возможности "Расширенного" плана
                                </li>
                                <li><i class="bi bi-check-circle-fill text-success"></i>Создание опросов с открытыми
                                    вопросами</li>
                                <li><i class="bi bi-check-circle-fill text-success"></i>Графическая статистика, экспорт
                                    статистики</li>
                                <li><i class="bi bi-check-circle-fill text-success"></i>Персональный менеджер поддержки</li>
                            </ul>
                        </div>
                        @if ($user->level == 3)
                            <div class="text-center">
                                <span class="badge p-2 col-5 bg-success">Текущая подписка</span>
                            </div>
                        @else
                            <form action="{{ route('request.upgrade') }}" method="POST"
                                class="d-flex justify-content-center">
                                @csrf
                                <input type="hidden" name="level_id"
                                    value="{{ \App\Models\Level::where('name', 'Премиум')->first()->id ?? '' }}">
                                <button type="submit" style="color: #eaf0f1; background: #6967da; border: 0px"
                                    class="btn p-2 col-5 btn-primary rounded-pill shadow-sm">Выбрать
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        <div class="mt-5">
            <h2 class="text-center mb-4" style="color: white;">История запросов на повышение подписки</h2>

            @if ($upgradeHistory->isEmpty())
                <p class="text-center" style="color: white;">У вас пока нет истории запросов на повышение подписки.</p>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-dark text-white">
                        <thead>
                            <tr>
                                <th class="text-center">Запрошенный уровень</th>
                                <th class="text-center">Статус</th>
                                <th class="text-center">Причина отклонения</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($upgradeHistory as $request)
                                <tr>
                                    <td class="text-center">
                                        {{ $request->level->name }}
                                    </td>
                                    <td class="text-center">
                                        @if ($request->status === 'pending')
                                            <span class="badge bg-warning text-dark">На рассмотрении</span>
                                        @elseif ($request->status === 'approved')
                                            <span class="badge bg-success">Одобрен</span>
                                        @elseif ($request->status === 'rejected')
                                            <span class="badge bg-danger">Отклонен</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($request->status === 'rejected' && $request->why_no)
                                            {{ $request->why_no }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </main>
@endsection
