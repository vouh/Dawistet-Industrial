@extends('emails.layouts.branded', ['title' => $reply->subject, 'personal' => true, 'preheader' => \Illuminate\Support\Str::limit($reply->body, 90)])

@section('content')
    <p style="margin:0 0 16px">Hi {{ $enquiry->name }},</p>
    <div style="margin:0 0 20px;white-space:pre-line">{{ $reply->body }}</div>
    <p style="margin:0">Regards,<br /><strong>{{ config('site.company') }}</strong><br /><span style="color:#5f5a55;font-size:13px">{{ config('site.phone') }}</span></p>

    <p style="margin:28px 0 6px;font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#9a938c">Your enquiry · {{ $enquiry->created_at->format('j M Y') }}</p>
    <p style="margin:0;padding:10px 14px;border-left:3px solid #e5ded7;font-size:13px;color:#5f5a55;white-space:pre-line">{{ $enquiry->message }}</p>
@endsection
