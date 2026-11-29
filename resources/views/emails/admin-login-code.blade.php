@php($reset = ($purpose ?? 'sign-in') === 'reset')
@extends('emails.layouts.branded', ['title' => $reset ? 'Your password reset code' : 'Your admin sign-in code', 'preheader' => ($reset ? 'Your password reset code is ' : 'Your sign-in code is ')."{$code}. It expires in {$minutes} minutes."])

@section('content')
    <h1 style="margin:0 0 12px;font-size:22px;line-height:1.3;color:#0a1f4d;text-align:center;text-transform:uppercase;letter-spacing:.5px">{{ $reset ? 'Your password reset code' : 'Your sign-in code' }}</h1>
    <p style="margin:0 0 20px;text-align:center;font-size:13px;color:#56688c">{{ $reset ? 'Enter this code to set a new password.' : 'Enter this code to sign in.' }}</p>

    <table role="presentation" align="center" cellpadding="0" cellspacing="0" border="0" style="margin:0 auto 20px">
        <tr>
            <td style="padding:16px 28px;background:#eef4fe;border:1px dashed #0a5cd6;border-radius:8px;font-family:'Courier New',Courier,monospace;font-size:34px;font-weight:bold;letter-spacing:10px;color:#0a46b8">{{ $code }}</td>
        </tr>
    </table>

    <p style="margin:0 0 8px;text-align:center;font-size:13px;color:#56688c">The code expires in <strong style="color:#0a1f4d">{{ $minutes }} minutes</strong>.</p>
    <p style="margin:16px 0 0;text-align:center;font-size:12px;color:#8a97b3">{{ $reset ? 'If you didn’t ask to reset your password, ignore this email.' : 'If you didn’t try to sign in, ignore this email.' }}</p>
@endsection
