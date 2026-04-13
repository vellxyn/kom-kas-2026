@extends('layouts.template')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <div class="mb-6">
        <h1 class="text-xl font-semibold text-gray-800">Konfirmasi Penjualan</h1>
    </div>

    <form action="{{ route('staff.sale.confirm-member') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div>
                <h2 class="text-lg font-medium text-gray-700 mb-4">Produk yang Dibeli</h2>
                <ul class="space-y-4">
                    @php $i = 1; @endphp
                    @foreach ($products as $product)
                    <li class="bg-white p-4 rounded-md shadow-sm border">
                        <strong class="text-gray-900">{{ $i }}. {{ $product->name }}</strong>
                        <p class="text-sm text-gray-600">Harga: Rp {{ number_format($product->price,2,",",".") }}</p>
                        <p class="text-sm text-gray-600">Jumlah: {{ $filteredQuantities[$product->id] }}</p>
                        <p class="text-sm text-gray-600">Subtotal: Rp {{ number_format($product->price * $filteredQuantities[$product->id],2,",",".") }}</p>
                    </li>
                    @php $i++ @endphp
                    @endforeach
                </ul>
            </div>

            <div>
                <h2 class="text-lg font-medium text-gray-700 mb-4">Informasi Member</h2>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1" for="is_member">Member atau Bukan</label>
                    <select id="is_member" name="is_member" class="w-full border border-gray-300 p-2 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                        <option value="no">Bukan Member</option>
                        <option value="yes">Member</option>
                    </select>
                </div>

                <div class="mb-4 member-info hidden">
                    <label for="no_telp" class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="no_telp" id="no_telp" class="w-full border border-gray-300 p-2 rounded-md">
                </div>

                <div class="mb-4">
                    <label for="total_pay" class="block text-sm font-medium text-gray-700 mb-1">Jumlah Bayar</label>
                    <input type="text" class="w-full border border-gray-300 p-2 rounded-md" id="total_pay_rupiah">
                    <input type="hidden" name="total_pay" id="total_pay">
                </div>

                <input type="hidden" name="total_price" value="{{ $totalPrice }}">
                <input type="hidden" name="product_data" value="{{ json_encode($products->map(function ($product) use ($filteredQuantities) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'price' => $product->price,
                        'quantity' => $filteredQuantities[$product->id] ?? 0,
                        'subtotal' => $product->price * ($filteredQuantities[$product->id] ?? 0),
                    ];
                })) }}">

                <h3 class="mt-6 text-base font-semibold text-gray-800" id="total_amount_display">Total: Rp {{ number_format($totalPrice, 2, ",", ".") }}</h3>
            </div>
        </div>

        <div class="flex justify-between mt-6">
            <a href="{{ route('staff.sale.create') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md text-sm font-semibold">Kembali</a>
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-semibold">Tambah Penjualan</button>
        </div>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const select = document.getElementById('is_member');
    const memberFields = document.querySelectorAll('.member-info');
    const payDisplay = document.getElementById('total_pay_rupiah');
    const payHidden = document.getElementById('total_pay');
    const totalPrice = {{ $totalPrice }};

    const formatRupiah = n => 'Rp ' + n.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    const parseRupiah = str => parseInt(str.replace(/[^\d]/g, '') || '0');

    const toggleMemberFields = () => {
        memberFields.forEach(field => {
            const show = select.value === 'yes';
            field.classList.toggle('hidden', !show);
            const input = field.querySelector('input');
            if (!show && input) input.value = '';
        });
    };

    payHidden.value = totalPrice;
    payDisplay.value = formatRupiah(totalPrice);

    select.addEventListener('change', toggleMemberFields);

    payDisplay.addEventListener('change', () => {
        let val = parseRupiah(payDisplay.value);
        if (val < totalPrice) val = totalPrice;
        payHidden.value = val;
        payDisplay.value = formatRupiah(val);
    });
});
</script>
@endpush
@endsection
