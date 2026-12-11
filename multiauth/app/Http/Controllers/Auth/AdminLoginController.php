<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Separate sign-in page for the admin panel (/admin/login).
 * Only accounts with type "admin" get in; everyone else is signed straight back out.
 */
class AdminLoginController extends Controller
{
    use AuthenticatesUsers;

    protected $maxAttempts = 5;
    protected $decayMinutes = 5;

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function showLoginForm()
    {
        return view('auth.admin-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);
            return $this->sendLockoutResponse($request);
        }

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            if (Auth::user()->type === 'admin') {
                $request->session()->regenerate();
                $this->clearLoginAttempts($request);
                $intended = $request->session()->pull('url.intended');
                $path = $intended ? (string) parse_url($intended, PHP_URL_PATH) : '';
                return redirect()->to(str_starts_with($path, '/admin') ? $intended : route('admin.home'));
            }

            // Right password but not an admin: sign out again and don't reveal anything
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $this->incrementLoginAttempts($request);
        return redirect()->route('admin.login')
            ->withInput($request->only('email', 'remember'))
            ->with('error', 'These details do not match an admin account.');
    }
}
