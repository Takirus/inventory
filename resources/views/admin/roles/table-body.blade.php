<h1>Роли и права</h1>

<a href="{{ route('admin.roles.guardUpdate') }}" class="btn btn-primary mb-3">Все роли</a>
<div id="result"></div>

<table class="table table-striped" id="RolesPermissionTable">
    <thead>
    <tr>
        <th>Роль</th>
        <th>Идентификация</th>
        <th>Права</th>
        <th>Действия</th>
    </tr>
    </thead>
    <tbody id="RolesPermissionTable_tbody">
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


