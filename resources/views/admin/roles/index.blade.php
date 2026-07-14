@extends('layouts.app')

@section('content')
    <div class="container mt-4">

        @include('admin.roles.table-body')

        <div class="card mt-4">
            <div class="card-header">
                <h5 class="mb-0">Дополнительные настройки</h5>
            </div>
            <div class="card-body">

                <form method="POST" id="syncForm" action="{{ route('admin.roles.index') }}">
                    @csrf
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="syncCheckbox" name="sync_ad_and_web">
                        <label class="form-check-label" for="syncCheckbox">
                            Включить синхронизацию прав (для ролей, созданных через AD и Web-идентификацию)
                        </label>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
