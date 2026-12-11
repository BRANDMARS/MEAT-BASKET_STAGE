<?php
  
namespace App\Http\Controllers\Auth;
  
use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Support\AuthRedirect;
use Illuminate\Http\RedirectResponse;
  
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
    protected $redirectTo = RouteServiceProvider::HOME;
  
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }
    
    /**
     * Create a new controller instance.
     *
     * @return RedirectResponse
     */
    /** Lock the form for a few minutes after too many wrong passwords */
    protected $maxAttempts = 5;
    protected $decayMinutes = 5;

    /**
     * Sign in any account type and send it to its own dashboard.
     * Rate-limited, regenerates the session (prevents session fixation) and honours "Remember me".
     */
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
            $request->session()->regenerate();
            $this->clearLoginAttempts($request);

            $user = Auth::user();
            $home = AuthRedirect::homeFor($user);
            // Back to the page they came from (e.g. checkout), but never into another role's area
            $intended = $request->session()->pull('url.intended');
            $path = $intended ? parse_url($intended, PHP_URL_PATH) : null;
            $crossesRole = $path && (
                (str_starts_with($path, '/admin') && $user->type !== 'admin') ||
                (str_starts_with($path, '/manager') && $user->type !== 'manager')
            );
            return redirect()->to(($intended && !$crossesRole) ? $intended : $home);
        }

        $this->incrementLoginAttempts($request);
        return redirect()->route('login')
            ->withInput($request->only('email', 'remember'))
            ->with('error', 'The email address or password is incorrect.');
    }
}