@extends('layouts.main')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">

            <div class="card shadow">
                <div class="card-header text-center bg-primary text-white">
                    Вход в систему
                </div>

                <div class="card-body">
                    <form action="{{ route('login') }}" method="POST">
                        @csrf

                        {{-- Email/Login --}}
                        <div class="mb-3 row">
                            <label for="login" class="col-md-4 col-form-label text-md-end" id="login_label">Email</label>
                            <div class="col-md-6">
                                <input id="login" type="text"
                                       class="form-control @error('login') is-invalid @enderror"
                                       name="login" value="{{ old('login') }}" required autofocus>
                                @error('login')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        {{-- Пароль --}}
                        <div class="mb-3 row">
                            <label for="password" class="col-md-4 col-form-label text-md-end">Пароль</label>
                            <div class="col-md-6">
                                <input id="password" type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       name="password" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        @error('identity')
                        <div class="row">
                            <div class="col-md-6 offset-md-4">
                                <div class="alert alert-danger">
                                    {{ $message }}
                                </div>
                            </div>
                        </div>
                        @enderror

                        {{-- Запомнить меня --}}
                        <div class="mb-3 row">
                            <div class="col-md-6 offset-md-4">
                                <div class="form-check">
                                    <input class="form-check-input"
                                           type="checkbox"
                                           name="remember"
                                           id="remember"
                                           {{ old('remember') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="remember">
                                        Запомнить меня
                                    </label>
                                </div>

                                <br>
                                <!-- Выбор типа входа -->
                                <div class="mb-4">
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="radio" name="login_type" id="type_local" value="local" checked>
                                        <label class="form-check-label" for="type_local">
                                            Локальная учётная запись
                                        </label>
                                    </div>

                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="login_type" id="type_ad" value="ad">
                                        <label class="form-check-label" for="type_ad">
                                            Корпоративная учётная запись (Active Directory)
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Кнопка входа --}}
                        <div class="mb-0 row">
                            <div class="col-md-8 offset-md-4">
                                <button type="submit" class="btn btn-primary">
                                    Войти
                                </button>
                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection
