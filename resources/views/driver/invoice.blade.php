<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice #{{ str_pad($subscription->id, 5, '0', STR_PAD_LEFT) }} - Click Courier UK</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #1e293b; font-size: 14px; line-height: 1.6; }
        .container { max-width: 800px; margin: 0 auto; padding: 40px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 48px; padding-bottom: 32px; border-bottom: 2px solid #e2e8f0; }
        .logo { display: flex; align-items: center; gap: 12px; }
        .logo-icon { width: 48px; height: 48px; background: linear-gradient(135deg, #10b981, #14b8a6); border-radius: 12px; display: flex; align-items: center; justify-content: center; color: white; font-weight: 900; font-size: 18px; }
        .logo-text { font-size: 20px; font-weight: 800; color: #0f172a; }
        .logo-text span { color: #10b981; }
        .invoice-title { text-align: right; }
        .invoice-title h1 { font-size: 28px; font-weight: 800; color: #0f172a; text-transform: uppercase; letter-spacing: 2px; }
        .invoice-title p { color: #64748b; font-size: 13px; margin-top: 4px; }
        .details { display: flex; justify-content: space-between; margin-bottom: 40px; }
        .details-block h3 { font-size: 10px; font-weight: 700; color: #94a3b8; text-transform: uppercase; letter-spacing: 1.5px; margin-bottom: 8px; }
        .details-block p { color: #334155; font-size: 14px; }
        .details-block p strong { font-weight: 700; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 32px; }
        thead th { background: #f8fafc; text-align: left; padding: 12px 16px; font-size: 10px; font-weight: 700; color: #64748b; text-transform: uppercase; letter-spacing: 1px; border-bottom: 2px solid #e2e8f0; }
        thead th:last-child { text-align: right; }
        tbody td { padding: 16px; border-bottom: 1px solid #f1f5f9; }
        tbody td:last-child { text-align: right; font-weight: 700; }
        .totals { display: flex; justify-content: flex-end; margin-bottom: 48px; }
        .totals-table { width: 280px; }
        .totals-row { display: flex; justify-content: space-between; padding: 8px 0; font-size: 14px; }
        .totals-row.total { border-top: 2px solid #0f172a; padding-top: 12px; margin-top: 8px; font-size: 18px; font-weight: 800; }
        .footer { text-align: center; padding-top: 32px; border-top: 1px solid #e2e8f0; color: #94a3b8; font-size: 12px; }
        .status-badge { display: inline-block; padding: 3px 10px; border-radius: 99px; font-size: 11px; font-weight: 700; }
        .status-active { background: #ecfdf5; color: #059669; }
        .status-cancelled { background: #fef2f2; color: #dc2626; }
        .print-btn { position: fixed; bottom: 24px; right: 24px; background: #10b981; color: white; border: none; padding: 12px 24px; border-radius: 12px; font-weight: 700; font-size: 14px; cursor: pointer; box-shadow: 0 4px 12px rgba(16,185,129,0.3); }
        .print-btn:hover { background: #059669; }
        @media print {
            .print-btn { display: none; }
            body { padding: 0; }
            .container { padding: 20px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="logo">
                <div class="logo-icon">CC</div>
                <div>
                    <div class="logo-text">Click Courier <span>UK</span></div>
                    <p style="font-size: 11px; color: #64748b;">{{ setting('company.copyright', 'Click Courier UK LTD') }}</p>
                    <p style="font-size: 11px; color: #64748b;">{{ setting('company.address') }}</p>
                </div>
            </div>
            <div class="invoice-title">
                <h1>Invoice</h1>
                <p>#INV-{{ str_pad($subscription->id, 5, '0', STR_PAD_LEFT) }}</p>
                <p>{{ $subscription->created_at->format('d M Y') }}</p>
            </div>
        </div>

        <div class="details">
            <div class="details-block">
                <h3>Billed To</h3>
                <p><strong>{{ $user->first_name }} {{ $user->last_name }}</strong></p>
                <p>{{ $user->email }}</p>
                @if($user->phone)
                    <p>{{ $user->phone }}</p>
                @endif
            </div>
            <div class="details-block" style="text-align: right;">
                <h3>Payment Details</h3>
                <p>Status: <span class="status-badge {{ $subscription->status === 'active' ? 'status-active' : 'status-cancelled' }}">{{ ucfirst($subscription->status) }}</span></p>
                @if($subscription->stripe_checkout_session_id)
                    <p style="font-size: 12px; color: #94a3b8; margin-top: 4px;">Ref: {{ $subscription->stripe_checkout_session_id }}</p>
                @endif
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Period</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        <strong>{{ $subscription->plan_name }}</strong>
                        <br><span style="font-size: 12px; color: #64748b;">{{ $subscription->plan->tagline ?? '' }}</span>
                    </td>
                    <td>
                        {{ $subscription->starts_at?->format('d M Y') ?? 'N/A' }} - {{ $subscription->ends_at?->format('d M Y') ?? 'N/A' }}
                        <br><span style="font-size: 12px; color: #64748b;">{{ $subscription->plan_duration_snapshot ?? $subscription->plan->duration_months ?? 0 }} months</span>
                    </td>
                    <td>&pound;{{ number_format($subscription->amount_paid, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <div class="totals">
            <div class="totals-table">
                <div class="totals-row">
                    <span>Subtotal</span>
                    <span>&pound;{{ number_format($subscription->amount_paid, 2) }}</span>
                </div>
                <div class="totals-row">
                    <span>VAT (0%)</span>
                    <span>&pound;0.00</span>
                </div>
                <div class="totals-row total">
                    <span>Total</span>
                    <span>&pound;{{ number_format($subscription->amount_paid, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ setting('company.copyright', 'Click Courier UK LTD') }}. All rights reserved.</p>
            <p style="margin-top: 4px;">{{ setting('company.email', 'info@clickcourier.co.uk') }}</p>
        </div>
    </div>

    <button class="print-btn" onclick="window.print()">Print / Download PDF</button>
</body>
</html>
