@extends('emails.layouts.branded', ['title' => "New order {$order->reference}", 'preheader' => "{$order->customer_name} placed order {$order->reference}."])

@section('content')
    <h1 style="margin:0 0 4px;font-size:20px;line-height:1.3;color:#0a1f4d;text-transform:uppercase">New order {{ $order->reference }}</h1>
    <p style="margin:0 0 20px;font-size:13px;color:#56688c">Placed on the website {{ $order->created_at->format('j M Y, g:i a') }}</p>

    @include('emails.partials.details', ['rows' => array_filter([
        'Name' => $order->customer_name,
        'Company' => $order->company,
        'Phone' => $order->phone,
        'Email' => $order->email,
    ])])

    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:20px 0 0;font-size:14px">
        <tr>
            <td style="padding:8px 0;border-bottom:1px solid #e3e9f4;font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#56688c">Item</td>
            <td align="right" style="padding:8px 0;border-bottom:1px solid #e3e9f4;font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#56688c">Qty</td>
            <td align="right" style="padding:8px 0;border-bottom:1px solid #e3e9f4;font-size:11px;text-transform:uppercase;letter-spacing:1px;color:#56688c">Amount</td>
        </tr>
        @foreach ($items as $item)
            <tr>
                <td style="padding:10px 0;border-bottom:1px solid #eef2f9">{{ $item->description }}</td>
                <td align="right" style="padding:10px 0;border-bottom:1px solid #eef2f9">{{ rtrim(rtrim($item->quantity, '0'), '.') }}</td>
                <td align="right" style="padding:10px 0;border-bottom:1px solid #eef2f9">{{ $item->line_total ? 'KES '.number_format($item->line_total) : 'Price on request' }}</td>
            </tr>
        @endforeach
        <tr>
            <td colspan="2" style="padding:12px 0 0;font-weight:bold">Total</td>
            <td align="right" style="padding:12px 0 0;font-weight:bold">KES {{ number_format($order->total) }}</td>
        </tr>
    </table>

    @if ($order->notes)
        <p style="margin:20px 0 0;padding:12px 14px;background:#f6f8fc;font-size:13px;white-space:pre-line">{{ $order->notes }}</p>
    @endif
@endsection
