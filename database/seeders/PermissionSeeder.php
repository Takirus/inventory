<?php

namespace Database\Seeders;

use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;
use Spatie\Permission\Models\Role;
use Illuminate\Database\Seeder;
use App\Models\User;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Сброс кэша (Нужен согласно документации, даже при первом запуске)
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        //Права
        $permissions = [
            // Оборудование
            'view equipment', 'create equipment', 'view equipment details',
            'edit equipment', 'delete equipment', 'assign equipment', // назначение сотруднику
            'unassign equipment', 'change equipment status',
            'import equipment', 'export equipment', // импорт/экспорт из Excel/CSV

            // Заявки
            'create request', 'view own requests', 'view all requests',
            'view request details', 'edit request', 'assign request',
            'close request', 'delete request', 'comment request',

            // Редактирование пользователей
            'view users', 'view user details', 'create users', 'edit users', 'delete users',

            // Роли и права
            'view roles', 'create roles', 'edit roles', 'delete roles',
            'assign permissions', // управление правами

        ];

        foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
        }

        $admin = Role::create(['name' => 'admin']);
        foreach ($permissions as $permission) {
            $admin->givePermissionTo($permission);
        }

        $engineer = Role::create(['name' => 'engineer']);
        $engineer->givePermissionTo(['view equipment', 'view equipment details', 'create equipment',
            'edit equipment', 'delete equipment', 'assign equipment',
            'unassign equipment', 'change equipment status',
            'import equipment', 'export equipment',
            'create request', 'view own requests', 'view all requests',
            'view request details', 'edit request', 'assign request',
            'close request', 'delete request', 'comment request',]);

        $user = Role::create(['name' => 'user']);
        $user->givePermissionTo(['create request', 'view own requests']);
    }
}
