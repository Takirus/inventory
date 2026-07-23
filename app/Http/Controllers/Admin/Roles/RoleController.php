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
        $roles = Role::whereIn('guard_name', ['web'])
            ->with('permissions')
            ->orderBy('name')
            ->get();

        return view('admin.roles.index', compact('roles'));
    }

    public function guardUpdate(Request $request)
    {
        $data = $request->validate([
            'guard' => 'required|array|in:checkWeb,checkAD',
            'permLanguage' => 'required|string|in:Ru,En'
        ]);

        $guards = [];
        $permissionsLanguage = $data['permLanguage'];

        if(is_array($data['guard'])){
            if(in_array('checkWeb', $data['guard'])) {
                $guards[] = 'web';
            }

            if(in_array('checkAD', $data['guard'])) {
                $guards[] = 'ad';
            }
        } else{
            return response()->json([
                'success' => false,
                'message' => "The given data was invalid.",
            ]);
        }


        if($permissionsLanguage === "En")
        {
            $roles = Role::whereIn('guard_name', $guards)
                ->with('permissions')
                ->orderBy('name')
                ->get();
        }
        elseif($permissionsLanguage === "Ru")
        {
            $roles = Role::whereIn('guard_name', $guards)
                ->with('permissions')
                ->orderBy('name')
                ->get();

            foreach ($roles as $role){
                foreach($role->permissions as $permission){
                    $translatedPermission = __('permissions', ['name' => $permission->name]);
                }
            }
            $roles->permissions = [];

            foreach ($translatedPermission as $permission){
                $roles->permissions[] = $permission;
            }
        }
        dd($roles->permissions);

        return response()->json([
            'success' => true,
            'guards'  => $guards,
            'roles'  => $roles
        ]);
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
