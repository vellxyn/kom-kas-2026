@extends('layouts.template')

@section('content')
<div class="max-w-2xl mx-auto p-6 bg-white shadow-md rounded-xl mt-6">
    <h1 class="text-2xl font-bold mb-4 text-center">Struk Belanja</h1>

    {{-- Info Transaksi --}}
    <div class="text-sm text-gray-700 mb-4">
        <p><span class="font-medium">Invoice:</span> INV-20250409-001</p>
        <p><span class="font-medium">Tanggal:</span> {{ now()->format('d M Y, H:i') }}</p>
    </div>

    {{-- Daftar Item --}}
    <div class="divide-y divide-dashed text-sm">
        <div class="py-2 flex justify-between">
            <div>
                <p class="font-medium">Apel</p>
                <p class="text-gray-500">Qty: 2 x Rp 30.000</p>
            </div>
            <p class="font-semibold">Rp 60.000</p>
        </div>

        <div class="py-2 flex justify-between">
            <div>
                <p class="font-medium">Bibit Toge</p>
                <p class="text-gray-500">Qty: 1 x Rp 100.000</p>
            </div>
            <p class="font-semibold">Rp 100.000</p>
        </div>
    </div>

    {{-- Poin Digunakan --}}
    <div class="mt-4 text-sm flex justify-between text-gray-700">
        <p class="font-medium">Poin Digunakan</p>
        <p>-Rp 10.000</p>
    </div>

    {{-- Total --}}
    <div class="border-t mt-4 pt-4 flex justify-between text-base font-bold">
        <p>Total Bayar</p>
        <p>Rp 150.000</p>
    </div>

    <div class="mt-6 text-center">
        <button onclick="window.print()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-xl">
            Cetak Struk
        </button>
    </div>
</div>
@endsection