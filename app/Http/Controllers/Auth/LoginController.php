<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use LdapRecord\Laravel\Auth\Guard;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/account';

    public function login(Request $request)
    {
        $request->validate([
            'login_type' => 'required|in:local,ad',
            'login'      => 'required|string',
            'password'   => 'required|string',
        ]);

        $credentials = [
            'password' => $request->password,
        ];

        if ($request->login_type === 'ad') {
            $credentials['samaccountname'] = $request->login;
            $guard = 'ad';

            if(Auth::guard('ad')->attempt($credentials)) {
                $user = \App\Models\User::where('login',$request->login)->first();
                Auth::guard('web')->login($user);
            }
        } else {
            $credentials['email'] = $request->login;
            $guard = 'web';
        }


        if (Auth::guard($guard)->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/account');
        }

        return back()->withErrors([
            'login' => 'Неверные данные для входа.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('index'); // редирект на домашнюю
    }

    protected function authenticated(Request $request, $user)
    {
        $user->last_login_at = now();
        $user->save();
    }

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }
}
