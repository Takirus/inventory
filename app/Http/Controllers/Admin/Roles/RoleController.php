<?php

namespace App\Http\Controllers\Admin\Roles;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index(Request $request)
    {
        $selectedGuards = $request->query('guard', ['web']);

        $roles = Role::whereIn('guard_name', $selectedGuards)
            ->with('permissions')
            ->orderBy('name')
            ->get();

        // Галочки для формы
        $checkAD = in_array('ad', $selectedGuards) ? 'checked' : '';
        $checkWeb = in_array('web', $selectedGuards) ? 'checked' : '';

        // Только таблица (без навигации, head, body)
        $html = view('admin.roles.table-body', compact('roles'))
            ->render();

        return view('admin.roles.index', compact('roles', 'checkAD', 'checkWeb'));
    }

    public function edit(Role $role)
    {
        $permissions = Permission::all();
        return view('admin.roles.edit', compact('role', 'permissions'));
    }

    public function update(Request $request, Role $role)
    {
        $validated = $request->validate([
            'permissions' => 'nullable|array',
            'permissions.*' => 'exists:permissions,name',
        ]);

        $role->syncPermissions($validated['permissions'] ?? []);

        return redirect()->route('admin.roles.index')
            ->with('success', 'Права роли «' . $role->name . '» обновлены!');
    }

}
