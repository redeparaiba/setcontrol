@extends('emails.layout')

@section('title', '[SetCon] Novo Usuário Cadastrado')

@section('header_bg', '#080E1A')

@section('content')

    <h2 style="margin: 0 0 8px; font-size: 20px; font-weight: 600; color: #080E1A; letter-spacing: -0.02em;">Novo Usuário Cadastrado</h2>
    <p style="margin: 0 0 24px; font-size: 14px; color: #3D5080; line-height: 1.7;">Olá, um novo usuário se cadastrou no sistema.</p>

    {{-- Info box --}}
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #F4F6FA; border-radius: 10px; margin-bottom: 28px; border-left: 3px solid #1A56DB;">
        <tr><td style="padding: 20px 24px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; width: 140px; vertical-align: top;">Nome</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $newUser->name }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">E-mail</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 12px; font-weight: 500; font-family: 'DM Mono', Consolas, monospace;">{{ $newUser->email }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Data do Cadastro</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500; font-family: 'DM Mono', Consolas, monospace;">{{ $newUser->created_at->format('d/m/Y H:i') }}</td>
                </tr>
                <tr>
                    <td style="padding: 4px 0; color: #6B7FA8; font-size: 13px; vertical-align: top;">Nível de acesso</td>
                    <td style="padding: 4px 0; color: #0D1525; font-size: 13px; font-weight: 500;">{{ $newUser->role?->name ?? 'Usuário padrão' }}</td>
                </tr>
            </table>
        </td></tr>
    </table>

    {{-- CTA --}}
    <table role="presentation" cellpadding="0" cellspacing="0" style="margin-bottom: 28px;">
        <tr><td>
            <a href="{{ route('admin.users.show', $newUser) }}" style="display: inline-block; padding: 12px 28px; background-color: #1A56DB; color: #ffffff; text-decoration: none; border-radius: 10px; font-size: 14px; font-weight: 600; font-family: 'DM Sans', 'Segoe UI', sans-serif; box-shadow: 0 2px 8px rgba(26,86,219,0.3);">Acessar o sistema</a>
        </td></tr>
    </table>

    <div style="height: 1px; background: #E2E7F0; margin: 32px 0;"></div>
    <p style="margin: 0; font-size: 13px; color: #6B7FA8; line-height: 1.7;">Não reconhece este usuário? Acesse o sistema e desative o acesso.</p>
@endsection
