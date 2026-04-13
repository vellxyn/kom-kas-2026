@extends('layouts.template')

@section('content')
<div class="relative">
    <div class="max-w-4xl mx-auto bg-white shadow rounded-lg p-6 mt-6">
        <div class="text-center mb-6">
            <div class="mb-10">
                <h5 class="text-lg font-semibold mb-1">Toko Indonesia Hebat</h5>
                <p>Jl.raya Wangun Tajur 10, Wangun Tajur, Kec. Wangun Tajur, Kota Bandung</p>
            </div>
            <h1 class="text-2xl font-bold text-left">Nomor Invoice: <strong>INV-{{ $sales->id }}</strong></h1>
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <h5 class="text-lg font-semibold mb-1">Informasi Pelanggan</h5>
                <p><strong>Nama:</strong>{{ $sales->customer->name }}</p>
                <p><strong>Status:</strong>{{ $sales->customer->id != 1 ? 'MEMBER' : 'NON-MEMBER' }}</p>
            </div>
            <div class="text-right">
                <h5 class="text-lg font-semibold mb-1">Tanggal Transaksi</h5>
                <p>{{ $sales->sale_date }}</p>
            </div>
        </div>

        <div class="mt-6 overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 border border-gray-300">
                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="px-4 py-2 text-left text-sm font-medium">#</th>
                        <th class="px-4 py-2 text-left text-sm font-medium">Produk</th>
                        <th class="px-4 py-2 text-left text-sm font-medium">Harga</th>
                        <th class="px-4 py-2 text-left text-sm font-medium">Jumlah</th>
                        <th class="px-4 py-2 text-left text-sm font-medium">Subtotal</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
                    @php
                        $i = 1;
                    @endphp
                    @foreach ($sales->detailSales as $detailSale)
                    <tr>
                        <td class="px-4 py-2">{{ $i }}</td>
                        <td class="px-4 py-2">{{ $detailSale->product->name }}</td>
                        <td class="px-4 py-2 text-right">Rp {{ number_format($detailSale->product->price,2,",",".") }}</td>
                        <td class="px-4 py-2 text-right">{{ $detailSale->amount }}</td>
                        <td class="px-4 py-2 text-right">Rp {{ number_format($detailSale->sub_total,2,",",".") }}</td>
                    </tr>
                    @php
                        $i++;
                    @endphp
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-6 grid md:grid-cols-2 gap-4">
            <div>
                
            </div>
            <div>
                <p class="flex justify-between"><span><strong>Total Belanja:</strong></span> <span>Rp {{ number_format($sales->total_price,2,",",".") }}</span></p>
                <p class="flex justify-between"><span<strong>Total Poin Digunakan:</strong></span> <span>{{ $sales->total_pay - $sales->total_price }}</span></p>
                <p class="flex justify-between"><span><strong>Total Pembayaran:</strong></span> <span>Rp {{ number_format($sales->total_pay,2,",",".") }}</span></p>
                <p class="flex justify-between"><span><strong>Kembalian:</strong></span> <span>Rp {{ number_format($sales->total_return,2,",",".") }}</span></p>
                <p class="flex justify-between"><span><strong>Poin:</strong></span> <span>{{ $sales->poin }}</span></p>
                <p class="flex justify-between"><span><strong>Total Poin:</strong></span> <span>{{ $sales->total_poin }}</span></p>
            </div>
        </div>

        <div class="mt-6 flex justify-center gap-4">
            <a href="{{ route('staff.sale.create') }}" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-700">Kembali ke Penjualan</a>
            <a href="{{ route('staff.sale.generate-pdf', $sales) }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Cetak Struk</a>
        </div>
    </div>
</div>
@endsection