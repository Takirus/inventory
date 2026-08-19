<?php

namespace App\Http\Controllers\Admin\Roles;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Lang;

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
            $translations = Lang::get('permissions');
            $hasTranslations = is_array($translations);

            $roles = Role::whereIn('guard_name', $guards)
                ->with('permissions')
                ->orderBy('name')
                ->get();

            foreach ($roles as $role){
                $role->permissions->transform(function ($permission) use ($translations, $hasTranslations) {
//                    $translatedName = __('permissions.' . $permission->name);
//                    $permission->name = $translatedName;
                    if ($hasTranslations && isset($translations[$permission->name])) {
                        $permission->name = $translations[$permission->name];
                    }
                    return $permission;
                });
            }
        }

        return response()->json([
            'success' => true,
            'guards'  => $guards,
            'roles'  => $roles,
            'language' => $permissionsLanguage
        ]);
    }


    public function edit(Request $request,Role $role)
    {
        $data = $request->validate([
            'language' => 'required|string|in:Ru,En',
            'guard_name' => 'required|string|in:web,ad'
        ]);


        $permissions = Permission::where('guard_name', $data['guard_name'])->get();

        foreach ($permissions as $permission) {
            $originalName = $permission->getOriginal('name');

            $displayName = $data['language'] === 'Ru'
                ? __('permissions.' . $originalName)
                : $originalName;

            $permission->name = $displayName;
            $permission->display_original = $originalName;
        }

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
