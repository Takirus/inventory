@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2>Редактирование прав для роли: <strong>{{ $role->name }}</strong></h2>

        <form method="POST" action="{{ route('admin.roles.update', $role) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Права:</label>
                <div class="form-check">
                    @foreach ($permissions as $permission)
                        <div class="mt-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox"
                                       name="permissions[]"
                                       value="{{ $permission->display_original }}"
                                    {{ $role->hasPermissionTo($permission->display_original) ? 'checked' : '' }}>
                                <label class="form-check-label">
                                    {{ $permission->name }}
                                </label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <button type="submit" class="btn btn-success">Сохранить права</button>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-secondary">Отмена</a>
        </form>
    </div>
@endsection
