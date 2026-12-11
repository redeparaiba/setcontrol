<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', $siteName)</title>
</head>
<body style="margin: 0; padding: 0; background-color: #E8EBF0; font-family: 'DM Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background-color: #E8EBF0; padding: 40px 0;">
        <tr>
            <td align="center">
                <table role="presentation" width="560" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 12px 40px rgba(8,14,26,0.12), 0 4px 16px rgba(8,14,26,0.07);">

                    {{-- Header --}}
                    <tr>
                        <td style="background: @yield('header_bg', '#080E1A'); padding: 32px 40px;">
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    {{-- Logo icon --}}
                                    <td style="width: 36px; vertical-align: middle;">
                                        <div style="width: 36px; height: 36px; background-color: #1A56DB; border-radius: 9px; padding: 8px 9px;">
                                            <div style="height: 3px; width: 18px; background: white; border-radius: 2px; margin-bottom: 4px;"></div>
                                            <div style="height: 3px; width: 12px; background: white; border-radius: 2px; opacity: 0.7; margin-bottom: 4px;"></div>
                                            <div style="height: 3px; width: 8px; background: white; border-radius: 2px; opacity: 0.4;"></div>
                                        </div>
                                    </td>
                                    {{-- Brand name --}}
                                    <td style="padding-left: 12px; vertical-align: middle;">
                                        <span style="font-size: 17px; font-weight: 600; color: #ffffff; letter-spacing: -0.01em;">Set</span><span style="font-size: 17px; font-weight: 300; color: #5B90F8; letter-spacing: -0.01em;">Control</span>
                                    </td>
                                    {{-- Badge (opcional) --}}
                                    @hasSection('header_badge')
                                        <td style="text-align: right; vertical-align: middle;">
                                            @yield('header_badge')
                                        </td>
                                    @endif
                                </tr>
                            </table>
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding: 40px;">
                            @yield('content')
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="background-color: #F4F6FA; padding: 24px 40px; border-top: 1px solid #E2E7F0; text-align: center;">
                            <p style="margin: 0; font-size: 12px; color: #9AAAC8; line-height: 1.7;">
                                {{ $siteName }} &middot; {{ $siteDescription }}<br>
                                Dúvidas? <a href="mailto:{{ $contactEmail }}" style="color: #2B6FF5; text-decoration: none;">{{ $contactEmail }}</a>
                                @yield('footer_extra', '')
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
