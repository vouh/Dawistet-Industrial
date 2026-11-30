@extends('emails.layouts.branded', ['title' => 'New enquiry', 'preheader' => "{$enquiry->name} asked about {$enquiry->interest}."])

@section('content')
    <h1 style="margin:0 0 4px;font-size:20px;line-height:1.3;color:#1f1a17;text-transform:uppercase">New enquiry</h1>
    <p style="margin:0 0 20px;font-size:13px;color:#5f5a55">Sent from the contact page {{ $enquiry->created_at->format('j M Y, g:i a') }}</p>

    @include('emails.partials.details', ['rows' => array_filter([
        'Name' => $enquiry->name,
        'Company' => $enquiry->company,
        'Phone' => $enquiry->phone,
        'Email' => $enquiry->email,
        'Interested in' => $enquiry->interest,
    ])])

    <p style="margin:20px 0 0;padding:12px 14px;background:#faf8f6;font-size:14px;white-space:pre-line">{{ $enquiry->message }}</p>
@endsection
