<?php

namespace App\Http\Controllers\Admin\Users;

use App\Models\Role;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Equipment;
use App\Models\Request as ModelsRequest;
use App\Models\RequestStatus;
use App\Models\RequestStatusHistory;
use App\Models\Status;
use App\Models\StatusUser;
use App\Models\User;
use App\Rules\StatusEntity;
use Illuminate\Support\Facades\Auth;

class UpdateController extends Controller
{
    /**
     * Show the form for editing the specified resource.
     */
    public function edit($user)
    {
        $user = User::findOrFail($user);
        $equipments_user = Equipment::where('user_id', $user->id)->get();
        $all_statuses = Status::where('entity', 'user')->get();
        $departments = Department::all();
        $userGuard = $user->getGuardNameUser();

        $status_user = $user->statusUser()
            ->wherePivotNull('date_to')
            ->orderByDesc('status_user.created_at')
            ->first();

        return view('admin.users.edit',
        [
            'user' => $user,
            'equipments_user' => $equipments_user,
            'all_statuses' => $all_statuses,
            'departments' => $departments,
            'status_user' => $status_user,
            'roles' => \Spatie\Permission\Models\Role::where('guard_name',$userGuard)->get(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $userGuard = $user->getGuardNameUser();

        $data = $request->validate([
            'name' => 'required|string|max:100',
            'position' => 'required|string|max:100',
            'email' => 'required|email',
            'inside_code' => 'required|integer',
            'department_id' => 'required|integer|exists:departments,id',
            'roles' => 'nullable|array',
            'roles.*' => 'integer|exists:roles,id',
            'status_id' => ['required','integer','exists:status,id', new StatusEntity('status','entity','user')],
        ]);

        $user->update([
            'name' => $data['name'],
            'position' => $data['position'],
            'email' => $data['email'],
            'inside_code' => $data['inside_code'],
            'department_id' => $data['department_id'],
        ]);

        StatusUser::where('user_id', $user->id)
        ->whereNull(['date_to'])
        ->update(['date_to' => now()]);


        //Проверка на наличие ролей
        if ($request->has('roles')) {
            $roles = Role::where('guard_name', $userGuard)
                ->whereIn('id', $data['roles'])
                ->get();
            $user->syncRoles($roles);
        } else {
            return redirect()->back()->with('error','Необходимо указать хотя бы одну роль!!');
        }

        StatusUser::create([
            'user_id' => $user->id,
            'status_id' => $data['status_id'],
            'date_from' => now(),
        ]);

        return redirect()->route('admin.users.index')->with('success','Данные успешно обновлены!');
    }
}
