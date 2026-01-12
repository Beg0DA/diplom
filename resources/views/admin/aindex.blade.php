@extends('layouts/main_layout')

@section('content')
    <div class="container p-3">
        <h1 class="text-center mb-3 display-3" style="color: white;">Панель администратора</h1>

        <h2 class="text-center mb-3" style="color: white;">Запросы на повышение подписки</h2>

        @if ($requests->isEmpty())
            <p class="text-center" style="color: white;">Нет запросов на повышение подписки.</p>
        @else
            <table class="table table-bordered table-dark">
                <thead>
                    <tr>
                        <th class="text-center">Имя пользователя</th>
                        <th class="text-center">Выбранная подписка</th>
                        <th class="text-center">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($requests as $request)
                        <tr>
                            <td>{{ $request->user->name }}</td>
                            <td>{{ $request->level->name }}</td>
                            <td class="text-center">
                                <form action="{{ route('admin.reject_request', $request) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    <button type="submit"
                                        class="btn btn-success btn-sm rounded-pill shadow-sm">Одобрить</button>
                                </form>
                                <button type="button" class="btn btn-danger btn-sm rounded-pill shadow-sm"
                                    data-bs-toggle="modal" data-bs-target="#rejectModal{{ $request->id }}">Отклонить
                                </button>

                                <div class="modal fade" id="rejectModal{{ $request->id }}" tabindex="-1"
                                    aria-labelledby="rejectModalLabel{{ $request->id }}" aria-hidden="true">
                                    <div class="modal-dialog">
                                        <div class="modal-content bg-dark text-white">
                                            <div class="modal-header">
                                                <h5 class="modal-title" id="rejectModalLabel{{ $request->id }}">Укажите
                                                    причину отклонения</h5>
                                                <button type="button" class="btn-close btn-close-white"
                                                    data-bs-dismiss="modal" aria-label="Close"></button>
                                            </div>
                                            <form action="{{ route('admin.reject_request', $request->id) }}" method="POST">
                                                @csrf
                                                <div class="modal-body">
                                                    <div class="mb-3">
                                                        <label for="why_no" class="form-label">Причина отклонения:</label>
                                                        <textarea class="form-control bg-secondary text-white" id="why_no" name="why_no" rows="3" required></textarea>
                                                    </div>
                                                </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary rounded-pill shadow-sm"
                                                        data-bs-dismiss="modal">Закрыть
                                                    </button>
                                                    <button type="submit"
                                                        class="btn btn-danger rounded-pill shadow-sm">Отклонить
                                                        запрос</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
        <a href="{{ route('admin.new_form') }}" style="color: #eaf0f1; background: #6967da; border: 0px"
            class="btn btn-primary w-100 p-3 fs-2 rounded-pill shadow-sm mb-4">Создать голосование</a>
    </div>
@endsection
