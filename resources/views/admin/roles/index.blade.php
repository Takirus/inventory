@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        @include('admin.roles.table-body')

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Дополнительные настройки</h5>
            </div>
            <div class="card-body">
                <!-- Форма с галочками (выбор ролей с нужным guard) -->
                <form id="changeGuard">
                    @csrf
                    <label class="form-check-label">
                        Выберите отображаемый язык для прав у ролей
                    </label>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="permLanguage" id="Ru" value="Ru">
                        <label class="form-check-label" for="Ru">
                            Русский
                        </label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="permLanguage" id="En" value="En" checked>
                        <label class="form-check-label" for="Ru">
                            English
                        </label>
                    </div>

                    <div class="form-check form-check-inline me-4">
                        <input class="form-check-input" type="checkbox" id="checkAD" name="guard[]" value="checkAD">
                        <label class="form-check-label" for="checkAD">Права для AD пользователей</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input" type="checkbox" id="checkWeb" name="guard[]" value="checkWeb">
                        <label class="form-check-label" for="checkWeb">Права для Web пользователей</label>
                    </div>
                </form>

                @error('guard')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror

                <div id="errorResponse" class="invalid-feedback fw-bold"></div>

               {{-- <form method="POST" id="syncForm" action="{{ route('admin.roles.index') }}">
                    @csrf
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="syncCheckbox" name="sync_ad_and_web">
                        <label class="form-check-label" for="syncCheckbox">
                            Включить синхронизацию прав (для ролей, созданных через AD и Web-идентификацию)
                        </label>
                    </div>
                </form>--}}
            </div>
        </div>
    </div>
@endsection
