<?php

namespace App\Http\Controllers;

use App\Exports\ProductsExport;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Product::query();

        if ($search = request('search')) {
            $query->where('name', 'like', '%' . $search . '%');
        }
        
        $products = $query->orderBy('id', 'desc')->paginate(10);
        
        if (Auth::user()->role == 'admin') {
            return view('admin.product.index', compact('products'));
        } else {
            return view('staff.product.index', compact('products'));
        }        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'price' => 'required',
            'stock' => 'required',
            'image' => 'required|image',
        ]);

        $file = $request->file('image');
        $imageName = time() . '_' . $file->getClientOriginalName();
        $request->file('image')->storeAs('products', $imageName, 'public');

        Product::insert([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => 'products/' . $imageName,
        ]);

        return redirect()->back()->with('success', 'Produk berhasil dibuat');
    }

    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'nullable|string',
            'price' => 'nullable',
            'image' => 'nullable|image',
        ]);
    
        $data = [
            'name' => $request->name,
            'price' => $request->price,
        ];
    
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
    
            $file = $request->file('image');
            $imageName = time() . '_' . $file->getClientOriginalName();
            $file->storeAs('products', $imageName, 'public');
    
            $data['image'] = 'products/' . $imageName;
        }
    
        $product->update($data);
    
        return redirect()->back()->with('success', 'Produk berhasil diubah');
    }

    public function updateStock(Request $request, Product $product)
    {
        $request->validate([
            'stock' => 'required|integer|min:0',
        ]);
    
        $product->update([
            'stock' => $request->stock,
        ]);
    
        return redirect()->back()->with('success', 'Stok produk berhasil diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->back()->with('success', 'Produk berhasil dihapus');
    }

    public function exportExcel()
    {
        return Excel::download(new ProductsExport, 'products.xlsx');
    }
}
