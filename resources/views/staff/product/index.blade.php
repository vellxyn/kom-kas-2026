@extends('layouts.template')

@section('content')
<div>
    <h3 class="text-base font-semibold leading-6 text-gray-900">Produk</h3>
    <div class="flex justify-between items-start space-x-3 mt-5">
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
                        Nama
                    </th>
                    <th scope="col" class="px-4 py-3">
                        Harga
                    </th>
                    <th scope="col" class="px-4 py-3">
                        Stok
                    </th>
                    <th scope="col" class="px-4 py-3">
                        Gambar
                    </th>
                </tr>
            </thead>
            <tbody>
            @foreach ($products as $product)
            <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700">
                <th scope="row" class="px-5 py-5 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{ $product->name }}
                </th>
                <td class="px-5 py-5">
                    Rp {{ number_format($product->price,2,",",".") }}
                </td>
                <td class="px-5 py-5">
                    {{ $product->stock }}
                </td>
                <td class="px-5 py-5">
                    <img class="w-32 h-32 bg-cover" src="{{ asset('storage/' . $product->image) }}" alt="">
                </td>
            </tr>
            @endforeach
            </tbody>
        </table>
        <div class="p-5">
            {{ $products->links() }}
        </div>
    </div>
</div>
@endsection