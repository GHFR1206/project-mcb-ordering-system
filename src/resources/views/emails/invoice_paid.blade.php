<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            color: #333;
            line-height: 1.6;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            border: 1px solid #eee;
            padding: 20px;
            border-radius: 10px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #DA291C;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .logo {
            color: #DA291C;
            font-size: 24px;
            font-weight: bold;
        }

        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }

        .info-table td {
            padding: 5px;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .items-table th {
            background: #f8f8f8;
            text-align: left;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .items-table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
        }

        .total-section {
            text-align: right;
            margin-top: 20px;
        }

        .total-row {
            font-size: 18px;
            font-weight: bold;
            color: #DA291C;
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            font-size: 12px;
            color: #aaa;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="logo">McB</div>
            <p>Terima Kasih Atas Kunjungan Anda!</p>
        </div>

        <table class="info-table">
            <tr>
                <td><strong>No. Invoice:</strong> {{ $invoice->invoice_number }}</td>
                <td style="text-align: right;"><strong>Tanggal:</strong> {{ $invoice->created_at->format('d M Y H:i') }}
                </td>
            </tr>
            <tr>
                <td><strong>Pelanggan:</strong> {{ $invoice->order->customer_name }}</td>
                <td style="text-align: right;"><strong>Metode:</strong> {{ $invoice->payment_method }}</td>
            </tr>
        </table>

        <table class="items-table">
            <thead>
                <tr>
                    <th>Menu</th>
                    <th style="text-align: center;">Qty</th>
                    <th style="text-align: right;">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($invoice->order->items as $item)
                    <tr>
                        <td>
                            {{ $item->product_name }}<br>
                            <small style="color:#888">@ Rp {{ number_format($item->unit_price, 0, ',', '.') }}</small>
                        </td>
                        <td style="text-align: center;">{{ $item->quantity }}</td>
                        <td style="text-align: right;">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="total-section">
            <p>Subtotal: Rp {{ number_format($invoice->order->subtotal, 0, ',', '.') }}</p>
            <p>Pajak (10%): Rp {{ number_format($invoice->order->tax, 0, ',', '.') }}</p>
            <hr style="border: 0; border-top: 1px solid #eee;">
            <p class="total-row">Total: Rp {{ number_format($invoice->amount_paid, 0, ',', '.') }}</p>

            @if ($invoice->change > 0)
                <p style="color: #28a745;">Kembalian: Rp {{ number_format($invoice->change, 0, ',', '.') }}</p>
            @endif
        </div>

        <div class="footer">
            <p>Simpan email ini sebagai bukti pembayaran yang sah.</p>
            <p>&copy; {{ date('Y') }} McBAdmin System</p>
        </div>
    </div>
</body>

</html>
