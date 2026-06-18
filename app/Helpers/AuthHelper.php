<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Auth;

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

    /**
     * Проверка - аутентифицирован ли пользователь
     * @return bool
     */
    public static function check()
    {
        return Auth::guard('ad')->check() || Auth::guard('web')->check();
    }

}
