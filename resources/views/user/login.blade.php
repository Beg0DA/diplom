<head>
    <title>Логин</title>
</head>
@extends('layouts/main_layout')

@section('content')
    <div class="container p-3">
        <h1 class="text-center mb-3 display-3" style="color: white;">Вход</h1>
        <form action="{{ route('auth') }}" method="POST" class="m-auto">
            @csrf
            <div class="mb-3">
                @if ($errors->any())
                    <div class="p-3">
                        @foreach ($errors->all() as $error)
                            <p style="color: rgb(255, 61, 119);">{{ $error }}</p>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="mb-3">
                <label for="login" class="form-label fs-5" style="color: white;">Логин</label>
                <input type="text" class="form-control shadow-sm  p-3 rounded-pill" id="login" name="login">
            </div>
            <div class="mb-3">
                <label for="password" class="form-label fs-5" style="color: white;">Пароль</label>
                <input type="password" class="form-control shadow-sm  p-3 rounded-pill" id="password" name="password">
            </div>
            <button type="submit" style="color: #eaf0f1; background: #6967da; border: 0px"
                class="btn btn-primary w-100 p-3 fs-2 rounded-pill shadow-sm"> Войти</button>

        </form>
    </div>
@endsection
