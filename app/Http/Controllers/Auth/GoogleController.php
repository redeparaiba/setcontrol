<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function __construct(
        private NotificationService $notificationService
    ) {}

    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Exception $e) {
            Log::error('Falha na autenticação com o Google: ' . $e->getMessage());
            return redirect()->route('login')->withErrors([
                'oauth' => 'Falha na autenticação com o Google. Tente novamente.',
            ]);
        }

        $email  = $googleUser->getEmail();
        $domain = substr(strrchr($email, '@'), 1);
        $allowedDomains = config('services.google.allowed_domains', []);

        if (! in_array($domain, $allowedDomains, true)) {
            return redirect()->route('auth.denied')->with('email', $email);
        }

        $user = User::firstOrCreate(
            ['email' => $email],
            [
                'name'              => $googleUser->getName(),
                'google_id'         => $googleUser->getId(),
                'avatar'            => $googleUser->getAvatar(),
                'role_id'           => User::DEFAULT_ROLE_ID,
                'email_verified_at' => now(),
                'password'          => null,
            ]
        );

        // Usuário criado agora via Google OAuth → notifica administradores
        if ($user->wasRecentlyCreated) {
            try {
                $this->notificationService->notifyUserRegistered($user);
            } catch (\Exception $e) {
                Log::channel('mail')->error('Falha ao enviar notificação de novo usuário cadastrado.', [
                    'user_id'   => $user->id,
                    'exception' => $e->getMessage(),
                ]);
            }
        }

        // Usuário já existia (cadastro manual) e está vinculando a conta Google pela primeira vez
        if (!$user->google_id) {
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar'    => $googleUser->getAvatar(),
            ]);
        }

        // Resetar tentativas de login
        $user->resetLoginAttempts();

        Auth::login($user, remember: true);

        return redirect()->intended(route($user->defaultRoute()));
    }

    public function denied()
    {
        return view('auth.denied');
    }
}
