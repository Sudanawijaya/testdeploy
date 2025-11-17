<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\AuthenticatesUsers;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    /**
     * Ke mana pengguna diarahkan setelah login.
     */
    protected $redirectTo = '/products';

    /**
     * Membuat instance controller baru.
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Arahkan pengguna ke halaman utama setelah logout.
     */
    protected function loggedOut(Request $request)
    {
        return redirect('/');
    }
}
