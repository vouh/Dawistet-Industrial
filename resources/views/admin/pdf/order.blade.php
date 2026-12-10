{{-- Printable A4 order PDF rendered by Dompdf (tables and simple CSS only). --}}
@php
    $qty = fn ($n) => rtrim(rtrim(number_format((float) $n, 2), '0'), '.');
    $siteHost = preg_replace('#^https?://#', '', rtrim((string) config('site.live_url'), '/'));
@endphp
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Order {{ $doc->reference }} — {{ config('site.company') }}</title>
    <style>
        @page { size: A4; margin: 14mm 15mm 16mm; }
        * { box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9.5pt;
            line-height: 1.45;
            color: #1f1a17;
            margin: 0;
            padding: 0;
        }
        .brand-bar {
            height: 6px;
            background: #cc4a0b;
            border-top: 3px solid #6b280d;
            border-bottom: 2px solid #fa8c1e;
            margin-bottom: 18px;
        }
        table { width: 100%; border-collapse: collapse; }
        .header-table td { vertical-align: top; }
        .logo-img { height: 46px; width: auto; display: block; margin-bottom: 8px; }
        .company-name { font-size: 11pt; font-weight: bold; color: #1f1a17; margin: 0 0 2px; }
        .muted { color: #5f5a55; }
        .small { font-size: 8.5pt; }
        .mono { font-family: 'DejaVu Sans Mono', monospace; }
        .doc-title {
            font-size: 24pt;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #6b280d;
            margin: 0;
            line-height: 1;
        }
        .doc-ref {
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 12pt;
            font-weight: bold;
            color: #cc4a0b;
            margin: 6px 0 8px;
        }
        .meta-table { width: auto; margin-left: auto; }
        .meta-table td { padding: 1.5px 0 1.5px 12px; font-size: 8.5pt; }
        .meta-label { color: #5f5a55; text-align: right; }
        .meta-val { font-weight: bold; text-align: right; }

        .section-box {
            margin-top: 18px;
            padding: 10px 12px;
            background: #fdf8f4;
            border-left: 3px solid #cc4a0b;
            border-top: 1px solid #eadfd6;
            border-right: 1px solid #eadfd6;
            border-bottom: 1px solid #eadfd6;
        }
        .eyebrow {
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 7.5pt;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            color: #cc4a0b;
            margin: 0 0 4px;
            font-weight: bold;
        }
        .customer-name { font-size: 11.5pt; font-weight: bold; margin: 0 0 2px; }

        .items-table { margin-top: 16px; }
        .items-table th {
            background: #6b280d;
            color: #ffffff;
            text-align: left;
            font-size: 8.5pt;
            font-weight: bold;
            padding: 7px 8px;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .items-table td {
            padding: 7px 8px;
            border-bottom: 1px solid #e5ded7;
            vertical-align: top;
        }
        .items-table tr:nth-child(even) td { background: #fcfaf8; }
        .num { text-align: right; }

        .totals-wrap { margin-top: 14px; }
        .totals-table { width: 255px; margin-left: auto; }
        .totals-table td { padding: 3.5px 0; font-size: 9pt; }
        .totals-table .total-row td {
            border-top: 2px solid #6b280d;
            padding-top: 7px;
            padding-bottom: 5px;
            font-size: 12pt;
            font-weight: bold;
            color: #6b280d;
        }
        .totals-table .balance-row td {
            border-top: 1px solid #e5ded7;
            padding-top: 5px;
            font-weight: bold;
            color: #cc4a0b;
        }

        .notes-box {
            margin-top: 16px;
            padding: 10px 12px;
            background: #f9f6f3;
            border: 1px solid #e5ded7;
        }
        .notes-text { margin: 0; white-space: pre-line; font-size: 8.8pt; }

        .footer-band {
            margin-top: 24px;
            padding-top: 12px;
            border-top: 2px solid #6b280d;
            page-break-inside: avoid;
        }
        .footer-table td { vertical-align: middle; }
        .qr-cell { width: 86px; text-align: right; }
        .qr-frame {
            display: inline-block;
            padding: 4px;
            border: 1.5px solid #cc4a0b;
            background: #ffffff;
        }
        .qr-img { width: 72px; height: 72px; display: block; }
        .site-pill {
            display: inline-block;
            margin-top: 4px;
            padding: 2px 7px;
            background: #fdf1e8;
            border: 1px solid #f0cbb2;
            color: #6b280d;
            font-family: 'DejaVu Sans Mono', monospace;
            font-size: 8pt;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="brand-bar"></div>

    <table class="header-table">
        <tr>
            <td style="width: 58%;">
                @if ($logo)
                    <img src="{{ $logo }}" alt="{{ config('site.company') }}" class="logo-img" />
                @endif
                <p class="company-name">{{ config('site.company') }}</p>
                <p class="small muted" style="margin: 0;">
                    {{ config('site.location') }}<br>
                    WhatsApp: {{ config('site.phone') }} · Call: {{ config('site.phone_team') }}<br>
                    {{ config('site.email') }} · {{ $siteHost }}
                </p>
            </td>
            <td style="width: 42%; text-align: right;">
                <p class="doc-title">{{ $kind }}</p>
                <p class="doc-ref">{{ $doc->reference }}</p>
                <table class="meta-table">
                    <tr>
                        <td class="meta-label">Date</td>
                        <td class="meta-val">{{ $doc->created_at->format('j M Y') }}</td>
                    </tr>
                    @if ($doc->due_date)
                        <tr>
                            <td class="meta-label">Due</td>
                            <td class="meta-val">{{ $doc->due_date->format('j M Y') }}</td>
                        </tr>
                    @endif
                    <tr>
                        <td class="meta-label">Status</td>
                        <td class="meta-val">{{ $doc->status->label() }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <div class="section-box">
        <p class="eyebrow">Customer</p>
        <p class="customer-name">{{ $doc->customer_name }}</p>
        <p class="small muted" style="margin: 0;">{{ collect([$doc->company, $doc->phone, $doc->email])->filter()->implode(' · ') }}</p>
    </div>

    <table class="items-table">
        <thead>
            <tr>
                <th style="width: 28px;">#</th>
                <th>Description</th>
                <th class="num" style="width: 78px;">Qty</th>
                <th class="num" style="width: 95px;">Unit price</th>
                <th class="num" style="width: 105px;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($doc->items as $item)
                <tr>
                    <td class="muted">{{ $loop->iteration }}</td>
                    <td>{{ $item->description }}</td>
                    <td class="num mono">{{ $qty($item->quantity) }}{{ $item->unit ? ' '.$item->unit : '' }}</td>
                    <td class="num mono">{{ number_format($item->unit_price) }}</td>
                    <td class="num mono">{{ number_format($item->line_total) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals-wrap">
        <table class="totals-table">
            <tr>
                <td class="muted">Subtotal</td>
                <td class="num mono">KES {{ number_format($doc->subtotal) }}</td>
            </tr>
            @if ($doc->discount)
                <tr>
                    <td class="muted">Discount</td>
                    <td class="num mono">− KES {{ number_format($doc->discount) }}</td>
                </tr>
            @endif
            @if ($doc->vat_rate)
                <tr>
                    <td class="muted">VAT {{ $doc->vat_rate }}%</td>
                    <td class="num mono">KES {{ number_format($doc->vat_amount) }}</td>
                </tr>
            @endif
            <tr class="total-row">
                <td>TOTAL</td>
                <td class="num mono">KES {{ number_format($doc->total) }}</td>
            </tr>
            <tr>
                <td class="muted">Paid</td>
                <td class="num mono">KES {{ number_format($doc->amount_paid) }}</td>
            </tr>
            <tr class="balance-row">
                <td>Balance due</td>
                <td class="num mono">KES {{ number_format($doc->balance()) }}</td>
            </tr>
        </table>
    </div>

    @if ($doc->notes)
        <div class="notes-box">
            <p class="eyebrow">Notes</p>
            <p class="notes-text">{{ $doc->notes }}</p>
        </div>
    @endif

    <div class="footer-band">
        <table class="footer-table">
            <tr>
                <td>
                    <p style="margin: 0 0 3px; font-weight: bold; color: #6b280d;">Thank you for your business.</p>
                    <p class="small muted" style="margin: 0;">
                        Scan the QR code to visit our website, explore products, or request another quote.<br>
                        WhatsApp: {{ config('site.phone') }} · Call: {{ config('site.phone_team') }}
                    </p>
                    <span class="site-pill">{{ $siteHost }}</span>
                </td>
                @if ($qrCode)
                    <td class="qr-cell">
                        <div class="qr-frame">
                            <img src="{{ $qrCode }}" alt="QR code for {{ $siteHost }}" class="qr-img" />
                        </div>
                    </td>
                @endif
            </tr>
        </table>
    </div>
</body>
</html>
