<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Invoice — {{ $bill->billing_month }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #f0f4f8; display: flex; justify-content: center; padding: 40px 20px; }
        .invoice {
            background: #fff;
            width: 680px;
            border-radius: 12px;
            box-shadow: 0 4px 30px rgba(0,0,0,0.12);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #0f2027, #2c5364);
            color: #fff;
            padding: 32px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header .brand { font-size: 1.6rem; font-weight: 700; color: #4fc3f7; letter-spacing: 1px; }
        .header .brand span { font-size: 0.85rem; color: #aaa; display: block; font-weight: 400; }
        .header .invoice-no { text-align: right; }
        .header .invoice-no h2 { font-size: 1.1rem; color: #4fc3f7; }
        .header .invoice-no p { font-size: 0.85rem; color: #ccc; }
        .body { padding: 36px 40px; }
        .section-title { font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; color: #888; margin-bottom: 6px; }
        .info-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 24px; margin-bottom: 32px; }
        .info-box p { font-size: 0.95rem; color: #333; line-height: 1.7; }
        .info-box strong { color: #111; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 28px; }
        thead tr { background: #f0f4f8; }
        th { padding: 12px 16px; text-align: left; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; color: #555; }
        td { padding: 14px 16px; border-bottom: 1px solid #eee; font-size: 0.95rem; color: #333; }
        .total-row td { font-weight: 700; font-size: 1.05rem; color: #111; border-bottom: none; border-top: 2px solid #ddd; }
        .status-badge {
            display: inline-block;
            padding: 4px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            background: {{ $bill->status === 'paid' ? '#d4edda' : '#f8d7da' }};
            color: {{ $bill->status === 'paid' ? '#155724' : '#721c24' }};
        }
        .footer {
            background: #f8f9fa;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-top: 1px solid #eee;
        }
        .footer p { font-size: 0.8rem; color: #999; }
        .print-btn {
            background: #0f2027;
            color: #4fc3f7;
            border: none;
            padding: 10px 24px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 600;
        }
        .print-btn:hover { background: #2c5364; }
        @media print {
            body { background: #fff; padding: 0; }
            .invoice { box-shadow: none; border-radius: 0; width: 100%; }
            .print-btn { display: none; }
        }
    </style>
</head>
<body>
<div class="invoice">
    <div class="header">
        <div class="brand">
            ⚡ AgriPower
            <span>Electric Power Distribution for Agriculture</span>
        </div>
        <div class="invoice-no">
            <h2>INVOICE</h2>
            <p>#{{ strtoupper(substr((string)$bill->_id, -8)) }}</p>
            <p>{{ now()->format('d M Y') }}</p>
        </div>
    </div>

    <div class="body">
        <div class="info-grid">
            <div class="info-box">
                <div class="section-title">Billed To</div>
                <p>
                    <strong>{{ $bill->farmer->name ?? 'N/A' }}</strong><br>
                    {{ $bill->farmer->address ?? '' }}<br>
                    {{ $bill->farmer->phone ?? '' }}
                </p>
            </div>
            <div class="info-box">
                <div class="section-title">Billing Details</div>
                <p>
                    <strong>Month:</strong> {{ $bill->billing_month }}<br>
                    <strong>Status:</strong> <span class="status-badge">{{ ucfirst($bill->status) }}</span>
                </p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Description</th>
                    <th>Units (kWh)</th>
                    <th>Rate (₹/unit)</th>
                    <th>Amount (₹)</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Electricity Usage — {{ $bill->billing_month }}</td>
                    <td>{{ $bill->units_consumed }}</td>
                    <td>{{ $bill->units_consumed > 0 ? number_format($bill->amount / $bill->units_consumed, 2) : '—' }}</td>
                    <td>{{ number_format($bill->amount, 2) }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="3" style="text-align:right;">Total Payable</td>
                    <td>₹{{ number_format($bill->amount, 2) }}</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div class="footer">
        <p>Thank you for using AgriPower. For queries contact support.</p>
        <button class="print-btn" onclick="window.print()">🖨 Print / Save PDF</button>
    </div>
</div>
</body>
</html>
