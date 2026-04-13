<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ProductsExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Product::all(); // You can use select() to limit columns if needed
    }

    public function headings(): array
    {
        return ['ID', 'Name', 'Price', 'Stock', 'Image Path', 'Created At', 'Updated At'];
    }

    public function map($product): array
    {
        return [
            $product->id,
            $product->name,
            $product->price,
            $product->stock,
            $product->image,
            $product->created_at,
            $product->updated_at,
        ];
    }
}
