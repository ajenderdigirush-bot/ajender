<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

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
    //protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('guest')->except('logout');
    //     $this->middleware('auth')->only('logout');
    // }

     public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    // protected function authenticated(Request $request, $user)
    // {
    //     // Role-based redirect
    //     if ($user->role === 'super_admin' || $user->role === 'admin') {
    //         //return redirect('/admin');
    //         return redirect()->route('admin.dashboard');
    //     } elseif ($user->role === 'user') {
    //         return redirect('/user');
    //     }

    //     return redirect('/home');
    // }

    //  protected function authenticated(Request $request, $user)
    // {
    //     // Debug: temporarily check user role
    //     switch($user->role) {
    //         case 'super_admin':
    //         case 'admin':
    //             return redirect()->route('admin.dashboard'); // named route recommended
    //         case 'user':
    //             return redirect()->route('user.dashboard');  // named route
    //         default:
    //             return redirect('/home');
    //     }
    // }

    protected function authenticated($request, $user)
    {
        if ($user->role === 'super_admin' || $user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($user->role === 'user') {
            return redirect()->route('user.dashboard');
        }
    }


}
