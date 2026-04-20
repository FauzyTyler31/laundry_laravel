<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice {{ $transaksi->kode_transaksi }}</title>
    <style>
        body { font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; color: #333; font-size: 14px; margin: 0; padding: 20px; line-height: 1.5; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, 0.15); border-radius: 8px; }
        .header { display: flex; justify-content: space-between; margin-bottom: 30px; border-bottom: 2px solid #eee; padding-bottom: 20px; }
        .title h2 { margin: 0; color: #6366f1; font-size: 24px; font-weight: 800; letter-spacing: 1px; }
        .info { text-align: right; }
        .info p { margin: 2px 0; }
        .info h3 { margin: 0 0 10px 0; color: #333; font-size: 20px; }
        .customer-details { display: flex; justify-content: space-between; margin-bottom: 30px; }
        .customer-details div { width: 48%; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table th, table td { padding: 12px 10px; text-align: left; border-bottom: 1px solid #ddd; }
        table th { background: #f8fafc; font-weight: 600; color: #555; }
        table td.text-right, table th.text-right { text-align: right; }
        table td.text-center, table th.text-center { text-align: center; }
        .totals { margin-top: 20px; border-top: 2px solid #eee; padding-top: 15px; width: 100%; }
        .totals-table { width: 100%; }
        .totals-table td { padding: 5px 10px; border-bottom: none; }
        .totals-table td:first-child { text-align: right; font-weight: 600; }
        .totals-table td:last-child { text-align: right; width: 150px; }
        .totals-table .total-row td { font-size: 18px; color: #6366f1; font-weight: 800; border-top: 2px solid #eee; padding-top: 10px; }
        .footer { text-align: center; margin-top: 40px; font-size: 12px; color: #777; border-top: 1px solid #eee; padding-top: 20px;}
        
        .badge { padding: 4px 8px; border-radius: 4px; font-size: 11px; font-weight: bold; background: #eee; color: #333; }
        .badge-member { background: #d1fae5; color: #065f46; }
        
        @media print {
            body { padding: 0; background: white; }
            .invoice-box { box-shadow: none; border: none; padding: 0; max-width: 100%; margin: 0; border-radius: 0; }
        }
    </style>
</head>
<body onload="window.print()">
    <div class="invoice-box">
        <div class="header">
            <div class="title">
                <h2>LAUNDRYER</h2>
                <h3>We Laundry You Relax</h3>
                <p>Jl. PPKD Jakarta Pusat<br>Telp: 08123456789</p>
            </div>
            <div class="info">
                <h3>INVOICE</h3>
                <p><strong>Nomor:</strong> {{ $transaksi->kode_transaksi }}</p>
                <p><strong>Tanggal:</strong> {{ $transaksi->tanggal_masuk->format('d/m/Y') }}</p>
                <p><strong>Kasir:</strong> {{ $transaksi->user->name }}</p>
            </div>
        </div>

        <div class="customer-details">
            <div>
                <strong>Pelanggan:</strong>
                <p>{{ $transaksi->customer->nama }} 
                   @if($transaksi->customer->is_member)
                       <span class="badge badge-member">MEMBER</span>
                   @endif
                <br>
                {{ $transaksi->customer->telepon }}<br>
                {{ $transaksi->customer->alamat ?: '-' }}</p>
            </div>
            <div>
                <strong>Informasi Pesanan:</strong>
                <p>Status: {{ $transaksi->status_label }}<br>
                Est. Selesai: {{ $transaksi->estimasi_selesai ? $transaksi->estimasi_selesai->format('d/m/Y') : '-' }}</p>
            </div>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Layanan</th>
                    <th class="text-center">Berat</th>
                    <th class="text-right">Harga/kg</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transaksi->details as $detail)
                <tr>
                    <td>{{ $detail->jenisService->nama_service }}</td>
                    <td class="text-center">{{ $detail->berat_kg }} kg</td>
                    <td class="text-right">Rp {{ number_format($detail->harga_per_kg, 0, ',', '.') }}</td>
                    <td class="text-right">Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="totals">
            <table class="totals-table">
                <tr>
                    <td>Subtotal:</td>
                    <td>Rp {{ number_format($transaksi->total_harga, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <td>Pajak (10%):</td>
                    <td>Rp {{ number_format($transaksi->pajak, 0, ',', '.') }}</td>
                </tr>
                @if($transaksi->diskon > 0)
                <tr>
                    <td>Diskon ({{ $transaksi->persen_diskon }}%):</td>
                    <td>- Rp {{ number_format($transaksi->diskon, 0, ',', '.') }}</td>
                </tr>
                @endif
                <tr class="total-row">
                    <td>TOTAL BAYAR:</td>
                    <td>Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</td>
                </tr>
            </table>
        </div>
        
        @if($transaksi->catatan)
        <div style="margin-top: 30px; padding: 15px; background: #f8fafc; border-radius: 6px;">
            <strong>Catatan:</strong> <p style="margin: 5px 0 0 0;">{{ $transaksi->catatan }}</p>
        </div>
        @endif

        <div class="footer">
            Terima kasih telah mempercayakan pakaian Anda pada Laundry Bestie.<br>
            Harap bawa invoice ini saat pengambilan pakaian.
        </div>
    </div>
</body>
</html>
