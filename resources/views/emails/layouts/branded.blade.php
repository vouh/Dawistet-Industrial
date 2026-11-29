{{-- Shared layout for every email the site sends. Table-based with inline styles so it renders in Gmail, Outlook and phone mail apps. --}}
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="color-scheme" content="light only" />
    <title>{{ $title ?? config('site.company') }}</title>
</head>
<body style="margin:0;padding:0;background:#eef2f9;-webkit-text-size-adjust:100%">
    @isset($preheader)
        <div style="display:none;max-height:0;overflow:hidden;opacity:0">{{ $preheader }}</div>
    @endisset

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="background:#eef2f9">
        <tr>
            <td align="center" style="padding:32px 16px">
                <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="max-width:520px;background:#ffffff;border-radius:10px;overflow:hidden;border:1px solid #dbe3f1">
                    {{-- Brand stripe --}}
                    <tr>
                        <td style="height:6px;line-height:6px;font-size:0;background:#0a5cd6;border-bottom:3px solid #fa8c1e">&nbsp;</td>
                    </tr>

                    {{-- Header --}}
                    <tr>
                        <td align="center" style="padding:28px 32px 8px">
                            <img src="{{ $message->embed(public_path('images/logo-mark-200.png')) }}" width="96" alt="{{ config('site.company') }}" style="display:block;width:96px;height:auto;border:0" />
                        </td>
                    </tr>

                    {{-- Body --}}
                    <tr>
                        <td style="padding:16px 32px 32px;font-family:Arial,Helvetica,sans-serif;font-size:15px;line-height:1.6;color:#0a1f4d">
                            @yield('content')
                        </td>
                    </tr>

                    {{-- Footer --}}
                    <tr>
                        <td style="padding:20px 32px;background:#f6f8fc;border-top:1px solid #e3e9f4;font-family:Arial,Helvetica,sans-serif;font-size:12px;line-height:1.6;color:#56688c;text-align:center">
                            <strong style="color:#0a1f4d">{{ config('site.company') }}</strong><br />
                            {{ config('site.location') }} &middot; {{ config('site.phone') }}
                        </td>
                    </tr>
                </table>

                @unless ($personal ?? false)
                    <p style="margin:16px 0 0;font-family:Arial,Helvetica,sans-serif;font-size:11px;color:#8a97b3">This is an automated message. Please don’t reply to it.</p>
                @endunless
            </td>
        </tr>
    </table>
</body>
</html>
