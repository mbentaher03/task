<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

protected function authenticated(Request $request, $user)
{
    if ($user->role === 'president') {
        return redirect()->route('admin.index');
    }
    if ($user->role === 'vicepresident') {
        return redirect()->route('vp.dashboard');
    }
    return redirect()->route('member.dashboard');
}
}