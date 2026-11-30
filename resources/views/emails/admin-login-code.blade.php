@extends('emails.layouts.branded', ['title' => 'Your admin sign-in code', 'preheader' => "Your sign-in code is {$code}. It expires in {$minutes} minutes."])

@section('content')
    <h1 style="margin:0 0 12px;font-size:22px;line-height:1.3;color:#1f1a17;text-align:center;text-transform:uppercase;letter-spacing:.5px">Your sign-in code</h1>
    <p style="margin:0 0 20px;text-align:center;font-size:13px;color:#5f5a55">Enter this code to sign in.</p>

    <table role="presentation" align="center" cellpadding="0" cellspacing="0" border="0" style="margin:0 auto 20px">
        <tr>
            <td style="padding:16px 28px;background:#fdf1e8;border:1px dashed #cc4a0b;border-radius:8px;font-family:'Courier New',Courier,monospace;font-size:34px;font-weight:bold;letter-spacing:10px;color:#a83c0b">{{ $code }}</td>
        </tr>
    </table>

    <p style="margin:0 0 8px;text-align:center;font-size:13px;color:#5f5a55">The code expires in <strong style="color:#1f1a17">{{ $minutes }} minutes</strong>.</p>
    <p style="margin:16px 0 0;text-align:center;font-size:12px;color:#9a938c">If you didn’t try to sign in, ignore this email.</p>
@endsection
