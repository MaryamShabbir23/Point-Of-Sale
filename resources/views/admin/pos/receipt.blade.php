<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Receipt {{ $sale->invoiceNumber() }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Courier New', monospace; font-size: 13px; background: #f5f5f5; }
        .receipt-wrapper { background: #fff; width: 320px; margin: 20px auto; padding: 20px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .receipt-header { text-align: center; border-bottom: 1px dashed #ccc; padding-bottom: 12px; margin-bottom: 12px; }
        .receipt-header h2 { font-size: 18px; letter-spacing: 2px; }
        .receipt-header p { color: #555; font-size: 11px; margin-top: 2px; }
        .receipt-meta { font-size: 11px; margin-bottom: 12px; color: #333; }
        .receipt-meta div { margin-bottom: 3px; }
        .divider { border: none; border-top: 1px dashed #ccc; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; }
        table th { text-align: left; font-weight: bold; padding: 3px 0; border-bottom: 1px dashed #ccc; }
        table td { padding: 4px 0; vertical-align: top; }
        table td:last-child, table th:last-child { text-align: right; }
        .totals { margin-top: 10px; border-top: 1px dashed #ccc; padding-top: 10px; }
        .totals div { display: flex; justify-content: space-between; margin-bottom: 4px; }
        .totals .grand-total { font-size: 15px; font-weight: bold; border-top: 1px solid #333; border-bottom: 1px solid #333; padding: 5px 0; margin: 6px 0; }
        .totals .change { color: #28a745; font-weight: bold; }
        .receipt-footer { text-align: center; margin-top: 16px; border-top: 1px dashed #ccc; padding-top: 12px; font-size: 11px; color: #555; }
        .print-btn { display: block; width: 320px; margin: 0 auto 10px; padding: 10px; background: #007bff; color: #fff; border: none; cursor: pointer; font-size: 14px; border-radius: 4px; }
        .no-print { text-align: center; margin-bottom: 5px; }
        @media print {
            body { background: #fff; }
            .no-print { display: none !important; }
            .receipt-wrapper { box-shadow: none; margin: 0; }
        }
    </style>
</head>
<body>

<div class="no-print">
    <button class="print-btn" onclick="window.print()">
        🖨️ Print Receipt
    </button>
</div>

<div class="receipt-wrapper" id="receipt-page">

    <div class="receipt-header">
        <h2>POS SYSTEM</h2>
        <p>Sales Receipt</p>
    </div>

    <div class="receipt-meta">
        <div><strong>Invoice:</strong> {{ $sale->invoiceNumber() }}</div>
        <div><strong>Date:</strong> {{ $sale->created_at->format('d M Y, h:i A') }}</div>
        <div><strong>Cashier:</strong> {{ $sale->cashier->name ?? '—' }}</div>
        <div><strong>Payment:</strong> Cash</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Item</th>
                <th style="text-align:center;">Qty</th>
                <th style="text-align:right;">Price</th>
                <th style="text-align:right;">Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($sale->items as $item)
            <tr>
                <td>
                    {{ $item->product_name }}
                    @if($item->barcode)
                    <br><span style="font-size:10px;color:#888;">{{ $item->barcode }}</span>
                    @endif
                </td>
                <td style="text-align:center;">{{ $item->quantity }}</td>
                <td style="text-align:right;">PKR {{ number_format($item->unit_price, 2) }}</td>
                <td style="text-align:right;">PKR {{ number_format($item->subtotal, 2) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div>
            <span>Subtotal</span>
            <span>PKR {{ number_format($sale->subtotal, 2) }}</span>
        </div>
        @if($sale->discount_amount > 0)
        <div style="color:#dc3545;">
            <span>
                Discount
                @if($sale->discount_type === 'percent')
                    ({{ number_format($sale->discount_amount / $sale->subtotal * 100, 1) }}%)
                @endif
            </span>
            <span>- PKR {{ number_format($sale->discount_amount, 2) }}</span>
        </div>
        @endif
        @if($sale->tax > 0)
        <div>
            <span>Tax @if($sale->store?->defaultTax?->is_inclusive)(Incl.)@endif</span>
            <span>PKR {{ number_format($sale->tax, 2) }}</span>
        </div>
        @endif
        <div class="grand-total">
            <span>TOTAL</span>
            <span>PKR {{ number_format($sale->total, 2) }}</span>
        </div>
        <div>
            <span>Cash Paid</span>
            <span>PKR {{ number_format($sale->cash_tendered, 2) }}</span>
        </div>
        <div class="change">
            <span>Change</span>
            <span>PKR {{ number_format($sale->change_amount, 2) }}</span>
        </div>
    </div>

    <div class="receipt-footer">
        <p>Thank you for your purchase!</p>
        <p style="margin-top:4px;">{{ now()->format('Y') }} &copy; POS System</p>
    </div>

</div>

<script>
    // Auto-open print dialog after render
    window.addEventListener('load', function () {
        setTimeout(function () { window.print(); }, 600);
    });
</script>
</body>
</html>
