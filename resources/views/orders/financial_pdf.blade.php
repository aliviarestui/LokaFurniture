<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        @page { margin: 1cm; }
        body { font-family: 'Helvetica', sans-serif; color: #2c1a0e; line-height: 1.5; margin: 0; }
        
        /* Watermark Background / Accent */
        .top-accent { position: absolute; top: -50px; right: -50px; width: 200px; height: 200px; background: #fff7ed; border-radius: 50%; z-index: -1; }

        .header-container { margin-bottom: 40px; border-bottom: 3px solid #f97316; padding-bottom: 20px; }
        .header-container table { width: 100%; border: none; }
        .brand-name { font-size: 28px; font-weight: bold; color: #f97316; margin: 0; }
        .report-title { font-size: 14px; text-transform: uppercase; letter-spacing: 2px; color: #8c6a4a; margin: 0; }
        
        /* Summary Cards */
        .summary-wrapper { margin-bottom: 30px; }
        .card { background: #f97316; color: white; padding: 20px; border-radius: 15px; width: 45%; float: left; }
        .card-secondary { background: #fff7ed; color: #ea580c; border: 1px solid #fdba74; padding: 20px; border-radius: 15px; width: 45%; float: right; }
        .clear { clear: both; }

        /* Table Style */
        .table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .table th { background-color: #f8fafc; color: #64748b; font-size: 10px; text-transform: uppercase; padding: 12px 10px; border-bottom: 2px solid #e2e8f0; text-align: left; }
        .table td { padding: 12px 10px; border-bottom: 1px solid #f1f5f9; font-size: 11px; vertical-align: top; }
        
        /* Status Badge */
        .badge { padding: 4px 8px; border-radius: 6px; font-size: 9px; font-weight: bold; text-transform: uppercase; }
        .badge-success { background: #dcfce7; color: #166534; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-info { background: #e0f2fe; color: #075985; }

        .product-list { margin: 5px 0 0 0; padding: 0; list-style: none; font-size: 10px; color: #64748b; }
        .product-item { margin-bottom: 2px; }

        .footer { position: fixed; bottom: 0; width: 100%; text-align: center; font-size: 10px; color: #94a3b8; border-top: 1px solid #f1f5f9; padding-top: 10px; }
        .text-right { text-align: right; }
        .font-bold { font-weight: bold; }
    </style>
</head>
<body>
    <div class="top-accent"></div>

    <div class="header-container">
        <table>
            <tr>
                <td>
                    <h1 class="brand-name">LOKA FURNITURE</h1>
                    <p class="report-title">{{ $title ?? 'LAPORAN TRANSAKSI' }}</p>
                </td>
                <td class="text-right">
                    <p style="margin:0; font-size: 11px;">Tanggal Cetak: <strong>{{ $date }}</strong></p>
                    <p style="margin:0; font-size: 11px;">Admin: <strong>{{ Auth::user()->name }}</strong></p>
                </td>
            </tr>
        </table>
    </div>

    <div class="summary-wrapper">
        <div class="card">
            <p style="margin:0; text-transform: uppercase; font-size: 10px; opacity: 0.9;">Total Pendapatan (Selesai)</p>
            <h2 style="margin:5px 0 0 0;">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h2>
        </div>
        <div class="card-secondary">
            <p style="margin:0; text-transform: uppercase; font-size: 10px;">Total Pesanan</p>
            <h2 style="margin:5px 0 0 0;">{{ count($orders) }} Transaksi</h2>
        </div>
        <div class="clear"></div>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th width="15%">No. Order</th>
                <th width="25%">Pelanggan & Produk</th>
                <th width="15%">Metode</th>
                <th width="15%" class="text-right">Ongkir</th>
                <th width="15%" class="text-right">Total</th>
                <th width="15%" class="text-right">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>
                    <span class="font-bold">#{{ $order->order_number }}</span><br>
                    <small style="color: #94a3b8;">{{ $order->created_at->format('d/m/Y H:i') }}</small>
                </td>
                <td>
                    <span class="font-bold">{{ $order->user->name }}</span>
                    <ul class="product-list">
                        @foreach($order->items as $item)
                            <li class="product-item">
                                {{ $item->product->name }} (x{{ $item->quantity }})
                            </li>
                        @endforeach
                    </ul>
                </td>
                <td>
                    <span style="font-size: 10px; color: #475569;">{{ strtoupper($order->payment_method) }}</span>
                </td>
                <td class="text-right" style="color: #94a3b8;">
                    {{ number_format($order->shipping_cost, 0, ',', '.') }}
                </td>
                <td class="text-right font-bold text-orange">
                    {{ number_format($order->total_price, 0, ',', '.') }}
                </td>
                <td class="text-right">
                    @php
                        $statusClass = match($order->status) {
                            'completed' => 'badge-success',
                            'paid', 'proccessing' => 'badge-warning',
                            default => 'badge-info',
                        };
                    @endphp
                    <span class="badge {{ $statusClass }}">
                        {{ $order->status }}
                    </span>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Laporan Transaksi Otomatis - Loka Furniture - Dicetak pada {{ now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>