<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice - Kasir App</title>
    <link rel="shortcut icon" href="{{ asset('assets/cart-image.png') }}" type="image/x-icon">
    <style>
        body {
            background-color: #f3f4f6;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 40px;
        }
        .invoice-box {
            max-width: 1000px;
            margin: auto;
            background: #ffffff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            color: #333;
        }
        .invoice-box h1 {
            font-size: 24px;
            margin-bottom: 0;
        }
        .invoice-box h4 {
            margin-top: 0;
            font-weight: normal;
            color: #555;
        }
        .info-grid {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
        }
        .info-grid div {
            width: 48%;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 30px;
        }
        .table th, .table td {
            padding: 12px;
            border: 1px solid #e5e7eb;
            text-align: left;
        }
        .table th {
            background-color: #f9fafb;
        }
        .summary {
            margin-top: 30px;
            width: 40%;
            margin-left: auto;
        }
        .summary p {
            display: flex;
            justify-content: space-between;
            margin: 6px 0;
        }
        .summary p strong {
            font-weight: 600;
        }
        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 12px;
            color: #888;
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div style="text-align: center;">
            <h5>Marvel Shop</h5>
            <p>Jl.Raya Tajur, Kota Bogor</p>
        </div>
        <div style="text-align: left;">
            <h1>Invoice</h1>
            <h4>Nomor Invoice: INV-{{ $sale->id }}</h4>
        </div>

        <div style="display: flex; justify-content: space-between;">
    
            <div style="margin-bottom: 20px; width: 50%;">
                <p><strong>Nama:</strong> {{ $sale->customer->name }}</p>
                <p><strong>Status:</strong> {{ $sale->customer->id != 1 ? 'MEMBER' : 'NON-MEMBER' }}</p>
            </div>
            <div style="width: 50%;">
                <h4 style="margin-bottom: 2px;">Tanggal Transaksi</h4>
                <p>{{ $sale->sale_date }}</p>
            </div>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach ($sale->detailSales as $detailSale)
                <tr>
                    <td>{{ $i }}</td>
                    <td>{{ $detailSale->product->name }}</td>
                    <td style="text-align: right;">Rp {{ number_format($detailSale->product->price,2,",",".") }}</td>
                    <td style="text-align: right;">{{ $detailSale->amount }}</td>
                    <td style="text-align: right;">Rp {{ number_format($detailSale->sub_total,2,",",".") }}</td>
                </tr>
                @php $i++; @endphp
                @endforeach
            </tbody>
        </table>

        <div class="summary">
            <p><span><strong>Total Belanja:</strong></span> <span>Rp {{ number_format($sale->total_price,2,",",".") }}</span></p>
            <p><span><strong>Poin Digunakan:</strong></span> <span>{{ $sale->total_pay - $sale->total_price }}</span></p>
            <p><span><strong>Total Pembayaran:</strong></span> <span>Rp {{ number_format($sale->total_pay,2,",",".") }}</span></p>
            <p><span><strong>Kembalian:</strong></span> <span>Rp {{ number_format($sale->total_return,2,",",".") }}</span></p>
            <p><span><strong>Poin Didapat:</strong></span> <span>{{ $sale->poin }}</span></p>
            <p><span><strong>Total Poin Sekarang:</strong></span> <span>{{ $sale->total_poin }}</span></p>
        </div>

        <div class="footer">
            <p>Terima kasih telah berbelanja Toko Indonesia Hebat!</p>
        </div>
    </div>
</body>
</html>