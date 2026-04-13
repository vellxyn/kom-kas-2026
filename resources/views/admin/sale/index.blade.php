@extends('layouts.template')

@section('content')
<div>
    <h3 class="text-base font-semibold leading-6 text-gray-900">Penjualan</h3>
    <div class="flex justify-between items-start space-x-3 mt-5">
    <a href="{{ route('admin.sale.export-excel') }}" class="bg-green-600 text-white px-4 text-sm font-semibold py-3 rounded-md hover:bg-green-700">
        Ekspor Ke Excel
    </a>
    <form action="#" method="GET">
        <div class="max-w-lg mx-auto">
            <div class="flex space-x-2">
                <div class="flex w-full rounded-md overflow-hidden">
                    <input type="text" name="search" class="w-full p-2 rounded-l-md border border-gray-300 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Cari..." value="{{ request('search') }}" />
                    <button class="bg-blue-600 text-white px-4 text-sm font-semibold py-2 rounded-r-md hover:bg-blue-700">Go</button>
                </div>
                <a href="{{ url()->current() }}" class="bg-white text-gray-700 px-4 text-sm font-semibold py-2 rounded-md border border-gray-300 hover:bg-gray-100">Hapus</a>
            </div>
        </div>
    </form>
    </div>
    <div class="relative overflow-x-auto shadow-md sm:rounded-lg mt-6">
        <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                    <th scope="col" class="px-4 py-3">
                        Nama Pembeli
                    </th>
                    <th scope="col" class="px-4 py-3">
                        Tanggal Penjualan
                    </th>
                    <th scope="col" class="px-4 py-3">
                        Total Harga
                    </th>
                    <th scope="col" class="px-4 py-3">
                        Dibuat Oleh
                    </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sales as $sale)
                <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                    <th scope="row" class="px-5 py-5 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                        {{ $sale->customer->name }}
                    </th>
                    <td class="px-5 py-5">
                        {{ $sale->sale_date }}
                    </td>
                    <td class="px-5 py-5">
                        Rp {{ number_format($sale->total_price,2,",",".") }}
                    </td>
                    <td class="px-5 py-5">
                        {{ $sale->user->name }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-5">
            {{ $sales->links() }}
        </div>
    </div>

    @foreach ($sales as $sale)
    <div id="show-modal-{{ $sale->id }}" tabindex="-1" aria-hidden="true" class="hidden overflow-y-auto overflow-x-hidden fixed top-0 right-0 left-0 z-50 justify-center items-center w-full md:inset-0 h-[calc(100%-1rem)] max-h-full">
        <div class="relative p-4 w-full max-w-md max-h-full">
            <div class="relative bg-white rounded-xl shadow-lg dark:bg-gray-800 p-6 space-y-4 text-sm text-gray-700 dark:text-gray-200">
                
                <div class="text-center border-b pb-3">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Detail Penjualan</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Invoice #: INV-{{ $sale->id }}</p>
                </div>
    
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <p><strong>Nama Pembeli:</strong><br>{{ $sale->customer->name }}</p>
                    </div>
                    <div class="text-right">
                        <p><strong>Tanggal:</strong><br>{{ $sale->sale_date }}</p>
                    </div>
                </div>
    
                <div class="border-t pt-3">
                    <h3 class="font-semibold mb-2">Produk Dibeli</h3>
                    <ul class="space-y-2">
                        @foreach ($sale->detailSales as $detailSale)
                        <li class="flex justify-between items-center">
                            <div>
                                <p class="font-medium">{{ $detailSale->product->name }}</p>
                                <p class="text-xs text-gray-500">x{{ $detailSale->amount }}</p>
                            </div>
                            <p>Rp{{ number_format($detailSale->sub_total, 0, ',', '.') }}</p>
                        </li>
                        @endforeach
                    </ul>
                </div>
    
                <div class="border-t pt-3 space-y-1">
                    <div class="flex justify-between">
                        <span>Total Belanja:</span>
                        <span>Rp{{ number_format($sale->total_price, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Poin Digunakan:</span>
                        <span>{{ $sale->total_pay - $sale->total_price }}</span>
                    </div>
                    <div class="flex justify-between font-semibold">
                        <span>Total Bayar:</span>
                        <span>Rp{{ number_format($sale->total_pay, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Kembalian:</span>
                        <span>Rp{{ number_format($sale->total_return, 0, ',', '.') }}</span>
                    </div>
                </div>
    
                <div class="border-t pt-3 space-y-1">
                    <div class="flex justify-between">
                        <span>Poin Didapat:</span>
                        <span>{{ $sale->poin }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Total Poin Tersimpan:</span>
                        <span>{{ $sale->total_poin }}</span>
                    </div>
                </div>
    
                <div class="text-center pt-4">
                    <p class="text-xs text-gray-500 dark:text-gray-400 italic">Terima kasih telah berbelanja bersama kami!</p>
                </div>
            </div>
        </div>
    </div>    
    @endforeach
</div>
@endsection