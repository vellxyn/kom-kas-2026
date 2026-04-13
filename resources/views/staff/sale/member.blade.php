@extends('layouts.template')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Konfirmasi Penjualan</h1>
    </div>

    <form action="{{ route('staff.sale.store') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h2 class="text-lg font-medium text-gray-700 mb-4">Produk yang Dibeli</h2>
                <ul class="space-y-4">
                    @php $i = 1; @endphp
                    @foreach ($products as $product)
                    <li class="bg-white p-4 rounded-md shadow-sm border">
                        <strong class="text-gray-900">{{ $i }}. {{ $product['name'] }}</strong>
                        <p class="text-sm text-gray-600">Harga: Rp {{ number_format($product['price'],2,",",".") }}</p>
                        <p class="text-sm text-gray-600">Jumlah: {{ $product['quantity'] }}</p>
                        <p class="text-sm text-gray-600">Subtotal: Rp {{ number_format($product['subtotal'],2,",",".") }}</p>
                    </li>
                    @php $i++ @endphp
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="text-lg font-medium text-gray-700 mb-4">Informasi Member</h2>

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Nama Member</label>
                    <input type="text" name="name" id="name" class="w-full border border-gray-300 p-2 rounded-md" value="{{ $customer->name }}">
                </div>

                <div class="mb-2">
                    <label for="total_pay" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Bayar</label>
                    <input type="text" name="total_pay" id="total_pay_rupiah" class="w-full border border-gray-300 bg-gray-200 p-2 rounded-md" disabled required>
                </div>

                <div class="mb-4">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="use_poin" id="use_poin" class="form-checkbox text-indigo-600" {{ $newMember ? 'disabled' : ''}}>
                        <span class="ml-2">Gunakan Poin</span>
                    </label>
                </div>
                
                <h3 class="mt-6 text-base font-semibold text-gray-800" id="total_amount_display">Total: Rp {{ number_format($totalPrice, 2, ",", ".") }}</h3>
            </div>
        </div>
        
        <input type="hidden" name="product_data" value="{{ json_encode($products) }}">
        <input type="hidden" name="no_telp" value="{{ $customer->no_telp }}">
        <input type="hidden" name="total_price" value="{{ $totalPrice }}">
        <input type="hidden" name="total_pay" value="{{ $totalPay }}">
        <input type="hidden" name="poin" id="poin" value="{{ $customer->poin }}">
        <input type="hidden" name="is_member" id="is_member" value="yes">
        <div class="flex justify-between mt-6">
            <a href="{{ route('staff.sale.detail') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm font-semibold">Kembali</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold">Tambah Penjualan</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const totalPayInput = document.getElementById('total_pay_rupiah');
        const totalPriceDisplay = document.getElementById('total_amount_display');
        const totalPay = {{ $totalPay }};

        function formatRupiah(amount) {
            return 'Rp ' + amount.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function parseRupiah(input) {
            return parseFloat(input.replace(/[^\d,-]/g, '').replace(',', '.'));
        }

        totalPayInput.value = formatRupiah(totalPay);
    });
</script>
@endpush
@endsection
