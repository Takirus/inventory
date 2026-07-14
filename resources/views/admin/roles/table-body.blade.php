<!-- Только таблица + галочки формы -->
<h1>Роли и права</h1>

<a href="{{ route('admin.roles.index') }}" class="btn btn-primary mb-3">Все роли</a>

<table class="table table-striped">
    <thead>
    <tr>
        <th>Роль</th>
        <th>Идентификация</th>
        <th>Права</th>
        <th>Действия</th>
    </tr>
    </thead>
    <tbody>
    @foreach ($roles as $role)
        <tr>
            <td><strong>{{ $role->name }}</strong></td>
            <td><strong>{{ $role->guard_name }}</strong></td>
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

<!-- Форма с галочками (сохранение отметок) -->
<form id="changeGuard" method="POST" action="{{ route('admin.roles.index') }}">
    @csrf
    <div class="form-check form-check-inline me-4">
        <input class="form-check-input" type="checkbox" id="checkAD" name="guard" {{ $checkAD ?? '' }}>
        <label class="form-check-label" for="checkAD">Права для AD пользователей</label>
    </div>
    <div class="form-check form-check-inline">
        <input class="form-check-input" type="checkbox" id="checkWeb" name="guard" {{ $checkWeb ?? '' }}>
        <label class="form-check-label" for="checkWeb">Права для Web пользователей</label>
    </div>
</form>
