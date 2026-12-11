<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class GoogleOauthEnabled
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Setting::get('google_oauth_enabled', false)) {
            return redirect()->route('login')->withErrors([
                'oauth' => 'A autenticação via Google está desativada no momento.',
            ]);
        }

        return $next($request);
    }
}
