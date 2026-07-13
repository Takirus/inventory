<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;
use App\Models\Role;
use App\Models\Permission;

class AuthHelper
{
    /**
     * Метод возвращает способ аутентификации пользователя (AD, почта или же null)
     * Используется для того что бы определить, через какой guard выполнять аутентификацию
     * @return \Illuminate\Contracts\Auth\Authenticatable|null
     */
    public static function user()
    {
        return Auth::guard('ad')->user() ?? Auth::guard('web')->user();
    }

    /**
     * Проверка на то какой guard используется в текущем запросе
     * @return string|null
     */
    public static function guard()
    {
        if (Auth::guard('ad')->check()) {
            return 'ad';
        }
        if (Auth::guard('web')->check()) {
            return 'web';
        }
        return null;
    }

    // ====================== ДОПОЛНИТЕЛЬНЫЕ ХЕЛПЕРЫ ДЛЯ SPATIE ======================

    /**
     * Проверка роли с учётом текущего guard'а
     */
    public static function hasRole($role)
    {
        $user = self::user();
        $guard = self::guard();

        if (!$user) return false;

        return $user->hasRole($role, $guard);
    }

    /**
     * Проверка права с учётом текущего guard'а
     */
    public static function can($permission)
    {
        $user = self::user();
        $guard = self::guard();

        if (!$user) return false;

        return $user->can($permission, $guard);
    }

    /**
     * Получить роль
     */
    public static function getRole()
    {
        $guard = self::guard();
        $user  = self::user();

        if (!$user) return null;

        return Role::where('name', $user->role ?? $user->getRoleNames()[0] ?? '')
            ->where('guard_name', $guard)
            ->first();
    }

}
