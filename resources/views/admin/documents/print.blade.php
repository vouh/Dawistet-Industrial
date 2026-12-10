{{-- Printable order. $doc is an Order, $kind is "Order". --}}
@php
    $qty = fn ($n) => rtrim(rtrim(number_format((float) $n, 2), '0'), '.');
@endphp
<!doctype html>
<html lang="en" class="light">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="robots" content="noindex, nofollow" />
    <title>{{ $kind }} {{ $doc->reference }} — {{ config('site.company') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;800;900&family=Inter:wght@400;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet" />
    @vite(['resources/css/admin.css'])
    @include('partials.admin-ping')
    <style>
        @page { size: A4; margin: 14mm; }
        @media print { .no-print { display: none !important; } body { background: #fff !important; } .sheet { box-shadow: none !important; border: 0 !important; margin: 0 !important; padding: 0 !important; } }
    </style>
</head>
<body class="font-sans bg-[#f4f0ec] text-[#1f1a17] min-h-screen">
    <div class="no-print max-w-[210mm] mx-auto px-4 pt-6 flex flex-wrap gap-3 justify-between items-center">
        <a href="{{ route('admin.orders.edit', $doc) }}" class="btn btn-ghost">← Back</a>
        <div class="flex items-center gap-3">
            <span id="pdf-status" class="hidden text-sm font-semibold text-emerald-700" role="status" aria-live="polite">Download successful</span>
            <button type="button" id="pdf-download-btn"
                    data-url="{{ route('admin.orders.pdf', $doc) }}"
                    data-filename="Dawistet-Order-{{ $doc->reference }}.pdf"
                    class="btn btn-primary inline-flex items-center gap-2">
                <svg id="pdf-spinner" class="hidden w-4 h-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"/><path class="opacity-90" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v3a5 5 0 0 0-5 5H4z"/></svg>
                <span id="pdf-label">Download PDF</span>
            </button>
        </div>
    </div>
    <script>
        document.getElementById('pdf-download-btn')?.addEventListener('click', async function () {
            if (this.disabled) return;
            const spinner = document.getElementById('pdf-spinner');
            const label = document.getElementById('pdf-label');
            const status = document.getElementById('pdf-status');
            this.disabled = true;
            spinner.classList.remove('hidden');
            status.classList.add('hidden');
            label.textContent = 'Generating PDF…';
            try {
                const res = await fetch(this.dataset.url, { credentials: 'same-origin' });
                if (!res.ok) throw new Error('Download failed');
                const blob = await res.blob();
                const cd = res.headers.get('content-disposition') || '';
                const match = cd.match(/filename="?([^"]+)"?/i);
                const filename = match ? match[1] : this.dataset.filename;
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = filename;
                document.body.appendChild(a);
                a.click();
                a.remove();
                setTimeout(() => URL.revokeObjectURL(url), 1000);
                status.textContent = 'Download successful';
                status.classList.remove('hidden');
                label.textContent = 'Downloaded ✓';
                setTimeout(() => { label.textContent = 'Download PDF'; }, 3000);
            } catch (e) {
                status.textContent = 'Could not download PDF. Try again.';
                status.classList.remove('hidden');
                label.textContent = 'Download PDF';
            } finally {
                spinner.classList.add('hidden');
                this.disabled = false;
            }
        });
    </script>

    <main class="sheet max-w-[210mm] mx-auto my-6 bg-white border border-black/10 p-[14mm] shadow-xl">
        <div class="brand-bar h-2 -mx-[14mm] -mt-[14mm] mb-8 print:mx-0 print:mt-0"></div>

        <header class="flex flex-wrap justify-between gap-6">
            <div>
                <div class="flex items-center gap-3">
                    <img src="{{ asset('images/logo-emblem-480.webp') }}" alt="" class="h-14 w-auto" width="480" height="218" />
                    <div class="leading-none">
                        <span class="wordmark wordmark-name text-[26px]">Dawistet</span>
                        <span class="wordmark wordmark-tech text-[12px] mt-1">Technology</span>
                        <span class="wordmark wordmark-ltd text-[8px] mt-1">Industrial Limited</span>
                    </div>
                </div>
                <p class="mt-4 text-sm text-[#5f5a55] leading-relaxed">{{ config('site.company') }}<br>{{ config('site.location') }}<br>{{ config('site.phone') }} · {{ config('site.email') }}</p>
            </div>
            <div class="text-right">
                <p class="font-display font-extrabold uppercase text-4xl leading-none">{{ $kind }}</p>
                <p class="mt-2 font-mono text-lg font-semibold">{{ $doc->reference }}</p>
                <dl class="mt-3 text-sm grid grid-cols-[auto_auto] gap-x-4 gap-y-1 justify-end">
                    <dt class="text-[#5f5a55]">Date</dt><dd>{{ $doc->created_at->format('j M Y') }}</dd>
                    @if ($doc->due_date)
                        <dt class="text-[#5f5a55]">Due</dt><dd>{{ $doc->due_date->format('j M Y') }}</dd>
                    @endif
                </dl>
            </div>
        </header>

        <section class="mt-8 border-t border-black/10 pt-5">
            <p class="font-mono text-[10px] uppercase tracking-[0.3em] text-[#cc4a0b]">Customer</p>
            <p class="mt-1 font-semibold text-lg">{{ $doc->customer_name }}</p>
            <p class="text-sm text-[#5f5a55]">{{ collect([$doc->company, $doc->phone, $doc->email])->filter()->implode(' · ') }}</p>
        </section>

        <table class="mt-6 w-full text-sm border-collapse">
            <thead>
                <tr class="bg-[#6b280d] text-white text-left">
                    <th class="py-2 px-3 font-semibold w-8">#</th>
                    <th class="py-2 px-3 font-semibold">Description</th>
                    <th class="py-2 px-3 font-semibold text-right">Qty</th>
                    <th class="py-2 px-3 font-semibold text-right">Unit price</th>
                    <th class="py-2 px-3 font-semibold text-right">Amount</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($doc->items as $item)
                    <tr class="border-b border-black/10">
                        <td class="py-2 px-3 text-[#5f5a55]">{{ $loop->iteration }}</td>
                        <td class="py-2 px-3">{{ $item->description }}</td>
                        <td class="py-2 px-3 text-right font-mono">{{ $qty($item->quantity) }}{{ $item->unit ? ' '.$item->unit : '' }}</td>
                        <td class="py-2 px-3 text-right font-mono">{{ number_format($item->unit_price) }}</td>
                        <td class="py-2 px-3 text-right font-mono">{{ number_format($item->line_total) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="mt-4 flex justify-end">
            <dl class="w-72 text-sm space-y-1">
                <div class="flex justify-between"><dt class="text-[#5f5a55]">Subtotal</dt><dd class="font-mono">KES {{ number_format($doc->subtotal) }}</dd></div>
                @if ($doc->discount)
                    <div class="flex justify-between"><dt class="text-[#5f5a55]">Discount</dt><dd class="font-mono">− KES {{ number_format($doc->discount) }}</dd></div>
                @endif
                @if ($doc->vat_rate)
                    <div class="flex justify-between"><dt class="text-[#5f5a55]">VAT {{ $doc->vat_rate }}%</dt><dd class="font-mono">KES {{ number_format($doc->vat_amount) }}</dd></div>
                @endif
                <div class="flex justify-between items-baseline border-t-2 border-[#6b280d] pt-2 mt-2">
                    <dt class="font-display font-extrabold uppercase text-xl">Total</dt>
                    <dd class="font-display font-extrabold text-2xl">KES {{ number_format($doc->total) }}</dd>
                </div>
                <div class="flex justify-between"><dt class="text-[#5f5a55]">Paid</dt><dd class="font-mono">KES {{ number_format($doc->amount_paid) }}</dd></div>
                <div class="flex justify-between font-semibold"><dt>Balance due</dt><dd class="font-mono">KES {{ number_format($doc->balance()) }}</dd></div>
            </dl>
        </div>

        @if ($doc->notes)
            <section class="mt-8 border-t border-black/10 pt-5">
                <p class="font-mono text-[10px] uppercase tracking-[0.3em] text-[#cc4a0b]">Notes</p>
                <p class="mt-2 text-sm whitespace-pre-line">{{ $doc->notes }}</p>
            </section>
        @endif

        @php($siteHost = preg_replace('#^https?://#', '', rtrim((string) config('site.live_url'), '/')))
        <footer class="mt-10 pt-5 border-t-2 border-[#6b280d] text-xs text-[#5f5a55] flex items-center justify-between gap-4">
            <div>
                <p class="font-semibold text-[#6b280d] text-sm">Thank you for your business.</p>
                <p class="mt-1">Scan the QR code to visit our website, explore products, or request another quote.</p>
                <p class="mt-1">WhatsApp: {{ config('site.phone') }} · Call: {{ config('site.phone_team') }}</p>
                <span class="inline-block mt-2 px-2 py-0.5 bg-[#fdf1e8] border border-[#f0cbb2] text-[#6b280d] font-mono font-semibold">{{ $siteHost }}</span>
            </div>
            <div class="shrink-0 p-1.5 border border-[#cc4a0b] bg-white">
                <img src="{{ asset('images/qr-dawistet.png') }}" alt="QR code for {{ $siteHost }}" class="w-20 h-20 block" width="240" height="240" />
            </div>
        </footer>
    </main>
</body>
</html>
