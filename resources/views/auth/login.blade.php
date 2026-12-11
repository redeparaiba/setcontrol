<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login | {{ $siteName }}</title>

    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any" type="image/x-icon">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,600;1,9..40,300&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>
<body>
    <div class="login-screen-wrap">
    <div class="login-wrapper">
        {{-- Lado esquerdo — Branding --}}
        <div class="login-brand">
            <div class="login-logo">
                <div class="login-logo-icon">
                    <span></span><span></span><span></span>
                </div>
                <div class="login-logo-text">{!! str_replace('Con', '<em>Con</em>', e($siteName)) !!}</div>
            </div>

            <div class="login-headline">{{$siteDescription}}</div>

            <div class="login-desc">
                Reserve câmeras, kits e acessórios com controle total de manutenção e histórico.
            </div>

            <div class="login-features">
                <div class="login-feature">
                    <div class="login-feature-icon">
                        <svg width="10" height="8" viewBox="0 0 10 8" fill="none"><path d="M1 4l3 3 5-6" stroke="#5B90F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    Reservas em tempo real
                </div>
                <div class="login-feature">
                    <div class="login-feature-icon">
                        <svg width="10" height="8" viewBox="0 0 10 8" fill="none"><path d="M1 4l3 3 5-6" stroke="#5B90F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    Controle de manutenções
                </div>
                <div class="login-feature">
                    <div class="login-feature-icon">
                        <svg width="10" height="8" viewBox="0 0 10 8" fill="none"><path d="M1 4l3 3 5-6" stroke="#5B90F8" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </div>
                    Gestão por kits completos
                </div>
            </div>
        </div>

        {{-- Lado direito — Formulário --}}
        <div class="login-form-panel">
            @if ($oauthEnabled && !$forceEmailLogin)
                {{-- Login via OAuth (Google) --}}
                <div class="login-form-title">Para acessar sua conta</div>
                <div class="login-form-sub">Entre com seu email institucional</div>

                @if ($errors->has('oauth'))
                    <div class="alert-error">
                        {{ $errors->first('oauth') }}
                    </div>
                @endif

                <a href="{{ route('auth.google') }}" class="btn-login">
                    <svg width="16" height="16" viewBox="0 0 18 18" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                        <path fill="#ffffff" d="M17.64 9.205c0-.639-.057-1.252-.164-1.841H9v3.481h4.844a4.14 4.14 0 0 1-1.796 2.716v2.259h2.908c1.702-1.567 2.684-3.875 2.684-6.615z"/>
                        <path fill="#ffffff" d="M9 18c2.43 0 4.467-.806 5.956-2.18l-2.908-2.259c-.806.54-1.837.86-3.048.86-2.344 0-4.328-1.584-5.036-3.711H.957v2.332A8.997 8.997 0 0 0 9 18z"/>
                        <path fill="#ffffff" d="M3.964 10.71A5.41 5.41 0 0 1 3.682 9c0-.593.102-1.17.282-1.71V4.958H.957A8.996 8.996 0 0 0 0 9c0 1.452.348 2.827.957 4.042l3.007-2.332z"/>
                        <path fill="#ffffff" d="M9 3.58c1.321 0 2.508.454 3.44 1.345l2.582-2.58C13.463.891 11.426 0 9 0A8.997 8.997 0 0 0 .957 4.958L3.964 7.29C4.672 5.163 6.656 3.58 9 3.58z"/>
                    </svg>
                    Entrar com Google
                </a>
            @else
                {{-- Login via Email/Senha --}}
                <div class="login-form-title">Acessar conta</div>
                <div class="login-form-sub">Entre com suas credenciais</div>

                @if ($errors->any() && !$errors->has('email') && !$errors->has('password'))
                    <div class="alert-error">
                        @foreach ($errors->all() as $error)
                            {{ $error }}<br>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login') }}" method="post">
                    @csrf

                    <div class="form-group">
                        <label class="form-label">E-mail</label>
                        <input type="email" name="email"
                               class="form-input @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="seu@email.com.br"
                               autofocus>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Senha</label>
                        <div class="password-wrap">
                            <input type="password" id="login_password" name="password"
                                   class="form-input @error('password') is-invalid @enderror"
                                   placeholder="••••••••">
                            <button type="button" class="toggle-password" data-target="login_password" title="Exibir/ocultar senha">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-row-between">
                        <label class="form-check">
                            <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                            Lembrar de mim
                        </label>
                    </div>

                    <button type="submit" class="btn-login">
                        Entrar
                    </button>
                </form>
            @endif
        </div>
    </div>
    </div>

    <script>
        document.querySelectorAll('.toggle-password').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var target = document.getElementById(this.getAttribute('data-target'));
                if (target) {
                    target.type = target.type === 'password' ? 'text' : 'password';
                }
            });
        });
    </script>
</body>
</html>
