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
        // Obtenemos el usuario de Google (usamos stateless por si acaso)
        $googleUser = Socialite::driver('google')->stateless()->user();

        // Buscamos si ya existe un usuario con ese email
        $user = User::where('email', $googleUser->getEmail())->first();

        if (!$user) {
            // Si no existe, lo creamos
            $user = User::create([
                'name' => $googleUser->getName(),
                'email' => $googleUser->getEmail(),
                'password' => bcrypt(Str::random(24)), // Contraseña aleatoria segura
                'google_id' => $googleUser->getId(), // Asegúrate de tener esta columna en tu DB
            ]);
        }

        // Iniciamos sesión manualmente
        Auth::login($user);

        // Redireccionamos al dashboard o home
        return redirect()->intended('/home');

    } catch (\Exception $e) {
        // Si algo falla, regresamos al login con un mensaje
        return redirect('/login')->with('error', 'Hubo un problema al autenticar con Google.');
    }
}

    public function authenticated(Request $request, $user)
    {
        $device = $request->header('User-Agent');
        $user->sessions()->create(['device' => $device]);

    }

}