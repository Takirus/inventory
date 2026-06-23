<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\PermissionRegistrar;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //Сброс кэша (Нужен согласно документации, даже при первом запуске)
        PermissionRegistrar::class->forgetCachedPermissions();

        //Права
        $permissions = [
            // Оборудование
            'view equipment', 'create equipment',
            'edit equipment', 'delete equipment', 'assign equipment', // назначение сотруднику
            'unassign equipment', 'change equipment status',
            'import equipment', 'export equipment', // импорт/экспорт из Excel/CSV

            // Заявки
            'create request', 'view own requests', 'view all requests',
            'view request details', 'edit request', 'assign request',
            'close request', 'delete request', 'comment request',

            // Пользователи
            'view users', 'create users', 'edit users', 'delete users',

            // Роли и права
            'view roles', 'create roles', 'edit roles', 'delete roles',
            'assign permissions', // управление правами
            
        ];

    }
}
