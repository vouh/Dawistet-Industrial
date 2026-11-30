@extends('emails.layouts.branded', ['title' => 'Reset your password', 'preheader' => "Use this link within {$hours} hours to choose a new password."])

@section('content')
    <h1 style="margin:0 0 12px;font-size:22px;line-height:1.3;color:#1f1a17;text-align:center;text-transform:uppercase;letter-spacing:.5px">Reset your password</h1>
    <p style="margin:0 0 24px;text-align:center;font-size:14px;color:#5f5a55">Hi {{ strtok($name, ' ') }}, click the button to choose a new password.</p>

    <table role="presentation" align="center" cellpadding="0" cellspacing="0" border="0" style="margin:0 auto 24px">
        <tr>
            <td style="background:#cc4a0b;border-bottom:3px solid #fa8c1e">
                <a href="{{ $url }}" style="display:inline-block;padding:14px 32px;font-family:Arial,Helvetica,sans-serif;font-size:15px;font-weight:bold;color:#ffffff;text-decoration:none;text-transform:uppercase;letter-spacing:1px">Reset password</a>
            </td>
        </tr>
    </table>

    <p style="margin:0 0 8px;text-align:center;font-size:13px;color:#5f5a55">The link expires in <strong style="color:#1f1a17">{{ $hours }} hours</strong> and works once.</p>
    <p style="margin:16px 0 0;text-align:center;font-size:12px;color:#9a938c">If you didn’t ask to reset your password, ignore this email.</p>
    <p style="margin:20px 0 0;font-size:11px;color:#9a938c;word-break:break-all;text-align:center">Button not working? Copy this link into your browser:<br />{{ $url }}</p>
@endsection
