@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1>Роли и права</h1>

        <a href="{{ route('admin.roles.index') }}" class="btn btn-primary mb-3">Все роли</a>

        <table class="table table-striped">
            <thead>
            <tr>
                <th>Роль</th>
                <th>Права</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach ($roles as $role)
                <tr>
                    <td><strong>{{ $role->name }}</strong></td>
                    <td>
                        @if ($role->permissions->count())
                            @foreach ($role->permissions as $perm)
                                <span class="badge bg-success">{{ $perm->name }}</span>
                            @endforeach
                        @else
                            <span class="text-muted">нет прав</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-sm btn-warning">
                            Редактировать
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endsection
