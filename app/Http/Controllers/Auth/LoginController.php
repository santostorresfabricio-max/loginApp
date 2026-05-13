<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Laravel\Socialite\Facades\Socialite; // Uso de la fachada completa
use App\Models\User;                    // IMPORTANTE: Para encontrar el modelo User
use Illuminate\Support\Facades\Auth;    // IMPORTANTE: Para usar Auth::login
use Illuminate\Support\Str;             // IMPORTANTE: Para usar Str::random
use Illuminate\Http\Request;            // IMPORTANTE: Para el método authenticated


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
    protected $redirectTo = '/home';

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


    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
{
    try {

        $googleUser = Socialite::driver('google')
            ->stateless()
            ->user();

        // 1. Buscar por provider/provider_id
        $user = User::where('provider', 'google')
            ->where('provider_id', $googleUser->getId())
            ->first();

        // 2. Si no existe, buscar por email
        if (!$user) {

            $user = User::where('email', $googleUser->getEmail())
                ->first();
        }

        // 3. Si todavía no existe, crear usuario
        if (!$user) {

            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password' => bcrypt(Str::random(24)),

                'provider' => 'google',
                'provider_id' => $googleUser->getId(),
            ]);

        } else {

            // 4. Si existe por email, actualizar provider
            $user->update([
                'provider' => 'google',
                'provider_id' => $googleUser->getId(),
            ]);
        }

        // Login
        Auth::login($user);

        return redirect()->intended('/home');

    } catch (\Exception $e) {

        dd($e->getMessage());
    }
}

    public function authenticated(Request $request, $user)
    {
        $device = $request->header('User-Agent');
        $user->sessions()->create(['device' => $device]);

    }


    
    public function redirectToFacebook()
    {
        return Socialite::driver('facebook')
        ->scopes(['email'])
        ->redirect();
        }

    public function handleFacebookCallback()
    {
    try {

        $facebookUser = Socialite::driver('facebook')
            ->stateless()
            ->user();

        $user = User::where('provider', 'facebook')
            ->where('provider_id', $facebookUser->getId())
            ->first();

        if (!$user) {

            $user = User::create([
                'name' => $facebookUser->getName() ?? 'Usuario Facebook',
                'email' => $facebookUser->getEmail(),
                'password' => bcrypt(Str::random(24)),

                'provider' => 'facebook',
                'provider_id' => $facebookUser->getId(),
            ]);
        }

        Auth::login($user);

        return redirect()->intended('/home');

    } catch (\Exception $e) {

        return redirect('/login')
            ->with('error', $e->getMessage());
    }
}

public function redirectToGithub()
{
    return Socialite::driver('github')->redirect();
}

public function handleGithubCallback()
{
    try {

        $githubUser = Socialite::driver('github')
            ->stateless()
            ->user();

        // 1. Buscar por provider/provider_id
        $user = User::where('provider', 'github')
            ->where('provider_id', $githubUser->getId())
            ->first();

        // 2. Si no existe, buscar por email
        if (!$user) {

            $user = User::where('email', $githubUser->getEmail())
                ->first();
        }

        // 3. Si todavía no existe, crear usuario
        if (!$user) {

            $user = User::create([
                'name' => $githubUser->getName()
                    ?? $githubUser->getNickname(),

                'email' => $githubUser->getEmail(),

                'password' => bcrypt(Str::random(24)),

                'provider' => 'github',

                'provider_id' => $githubUser->getId(),
            ]);

        } else {

            // 4. Si existe por email, actualizar provider
            $user->update([
                'provider' => 'github',
                'provider_id' => $githubUser->getId(),
            ]);
        }

        Auth::login($user);

        return redirect()->intended('/home');

    } catch (\Exception $e) {

        dd($e->getMessage());
    }
}


}



