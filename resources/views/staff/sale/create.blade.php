@extends('layouts.template')

@section('content')
<div class="relative">
    <h3 class="text-base font-semibold leading-6 text-gray-900">Tambah Penjualan</h3>

    @if (session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-4" role="alert">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mt-4" role="alert">
            <ul class="list-disc pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('staff.sale.detail') }}" method="POST" class="mt-6 pb-32">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach ($products as $product)
            <div class="bg-white shadow rounded-lg flex flex-col overflow-hidden"
                data-product-id="{{ $product->id }}"
                data-product-name="{{ $product->name }}"
                data-product-price="{{ $product->price }}"
                data-product-stock="{{ $product->stock }}">       
                <div class="p-4 flex justify-center items-center h-56 overflow-hidden bg-gray-100">
                    <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image" class="object-cover w-full h-full">
                </div>
                <div class="p-4 flex flex-col justify-between h-full">
                    <h5 class="text-center font-semibold text-lg">{{ $product->name }}</h5>
                    <p class="text-center text-sm text-gray-600 mt-1">Harga: {{ number_format($product->price,2,",",".") }}</p>
                    <p class="text-center text-sm text-gray-600">Stok: {{ $product->stock }}</p>
                    <div class="mt-3 flex justify-center items-center">
                        <button type="button" class="decrement px-3 py-1 border border-gray-300 text-gray-700 hover:bg-gray-100" data-id="{{ $product->id }}">-</button>
                        <input type="number" name="quantities[{{ $product->id }}]" id="quantity-{{ $product->id }}" class="product-quantity mx-2 w-16 text-center border border-gray-300 rounded" value="0" min="0">
                        <button type="button" class="increment px-3 py-1 border border-gray-300 text-gray-700 hover:bg-gray-100" data-id="{{ $product->id }}">+</button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 p-4 z-50 flex justify-between items-center shadow-md">
            <a href="{{ route('staff.sale.index') }}" class="bg-white text-gray-700 px-4 py-2 border border-gray-300 rounded hover:bg-gray-100">Kembali</a>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Selanjutnya</button>
        </div>
    </form>

    <div class="fixed bottom-24 right-6 w-72 bg-white shadow-lg border border-gray-200 rounded-xl p-4 z-40">
        <h4 class="font-semibold text-gray-800 mb-2">Ringkasan Order</h4>
        <ul class="summary-list text-sm text-gray-700 space-y-1 max-h-40 overflow-y-auto">

        </ul>
        <hr class="my-2">
        <div class="flex justify-between font-semibold">
            <span>Total</span>
            <span class="summary-total">Rp 0</span>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function () {
    const updateSummary = () => {
        const summaryList = document.querySelector(".summary-list");
        const summaryTotal = document.querySelector(".summary-total");
        summaryList.innerHTML = '';
        let total = 0;

        document.querySelectorAll('.product-quantity').forEach(input => {
            const qty = parseInt(input.value);
            if (qty > 0) {
                const card = input.closest('[data-product-id]');
                const name = card.getAttribute('data-product-name');
                const price = parseInt(card.getAttribute('data-product-price'));
                const subtotal = qty * price;
                total += subtotal;

                const li = document.createElement('li');
                li.classList.add('flex', 'justify-between');
                li.innerHTML = `<span>${name}</span><span>${qty} x Rp ${price.toLocaleString()}</span>`;
                summaryList.appendChild(li);
            }
        });

        summaryTotal.textContent = `Rp ${total.toLocaleString()}`;
    };

    document.querySelectorAll(".increment").forEach(button => {
        button.addEventListener("click", function () {
            const id = this.getAttribute("data-id");
            const input = document.getElementById("quantity-" + id);
            const card = input.closest('[data-product-id]');
            const stock = parseInt(card.getAttribute("data-product-stock"));
            const current = parseInt(input.value);

            if (current < stock) {
                input.value = current + 1;
                updateSummary();
            } else {
                Swal.fire({
                    icon: "error",
                    title: "Jumlah melebihi stok!",
                    showConfirmButton: false,
                    timer: 1500
                });
            }
        });
    });

    document.querySelectorAll(".decrement").forEach(button => {
        button.addEventListener("click", function () {
            const id = this.getAttribute("data-id");
            const input = document.getElementById("quantity-" + id);
            if (parseInt(input.value) > 0) {
                input.value = parseInt(input.value) - 1;
                updateSummary();
            }
        });
    });

    document.querySelectorAll('.product-quantity').forEach(input => {
        input.addEventListener('input', function () {
            const card = input.closest('[data-product-id]');
            const stock = parseInt(card.getAttribute("data-product-stock"));
            let value = parseInt(input.value);

            if (isNaN(value) || value < 0) {
                value = 0;
            } else if (value > stock) {
                value = stock;
                Swal.fire({
                    icon: "error",
                    title: "Jumlah melebihi stok!",
                    showConfirmButton: false,
                    timer: 1500
                });
            }

            input.value = value;
            updateSummary();
        });
    });

    updateSummary();
});
</script>
@endsection