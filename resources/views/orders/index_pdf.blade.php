<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; color: #333; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #f59e0b; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; vertical-align: top; }
        th { background-color: #fcf8f1; color: #2c1a0e; font-weight: bold; text-transform: uppercase; }
        .item-list { margin: 0; padding-left: 15px; }
        .order-number { font-weight: bold; color: #f59e0b; }
        .notes { font-style: italic; color: #666; font-size: 11px; }
    </style>
</head>
<body>
    <div class="header">
        <h2 style="margin:0;">{{ $title }}</h2>
        <p style="margin:5px 0 0 0;">Dicetak pada: {{ $date }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="20%">No. Pesanan</th>
                <th width="40%">Daftar Barang</th>
                <th width="20%">Pelanggan</th>
                <th width="20%">Catatan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($orders as $order)
            <tr>
                <td>
                    <span class="order-number">#{{ $order->order_number }}</span><br>
                    <small>{{ $order->created_at->format('d M Y') }}</small>
                </td>
                <td>
                    <ul class="item-list">
                        @foreach($order->items as $item)
                            <li>
                                <strong>{{ $item->product->name }}</strong><br>
                                Varian: {{ $item->variant->name ?? 'Default' }}<br>
                                <strong>Jumlah: {{ $item->quantity }} pcs</strong>
                            </li>
                        @endforeach
                    </ul>
                </td>
                <td>
                    <strong>{{ $order->customer->name }}</strong><br>
                    {{ $order->customer->phone ?? '' }}
                </td>
                <td class="notes">
                    {{ $order->notes ?? '-' }}
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>