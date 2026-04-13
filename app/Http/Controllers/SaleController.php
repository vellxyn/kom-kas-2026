<?php

namespace App\Http\Controllers;

use App\Exports\SalesExport;
use App\Models\Customer;
use App\Models\DetailSale;
use App\Models\Product;
use App\Models\Sale;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class SaleController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $query = Sale::with('customer', 'user', 'detailSales.product');

        if ($search = request('search')) {
            $query->whereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            })->orWhereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            });
        }

        if ($date = request('date')) {
            $query->whereDate('sale_date', $date);
        }

        if ($month = request('month')) {
            $query->whereMonth('sale_date', Carbon::parse($month)->month);
        }

        if ($year = request('year')) {
            $query->whereYear('sale_date', $year);
        }
        
        $sales = $query->orderBy('id', 'desc')->paginate(10);

        if (Auth::user()->role == 'admin') {
            return view('admin.sale.index', compact('sales'));
        } else {
            return view('staff.sale.index', compact('sales'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $products = Product::all();
        return view('staff.sale.create', compact('products'));
    }

    public function detail(Request $request)
    {
        $filteredQuantities = [];

        foreach ($request->input('quantities', []) as $key => $value) {
            if ($value > 0) {
                $filteredQuantities[$key] = $value;
            }
        }

        $products = Product::whereIn('id', array_keys($filteredQuantities))->get();
        $totalPrice = $products->sum(function ($product) use ($filteredQuantities) {
            return $product->price * $filteredQuantities[$product->id];
        });

        $customers = Customer::all();
        return view('staff.sale.detail', compact('products', 'totalPrice', 'customers', 'filteredQuantities'));
    }

    public function confirmMember(Request $request)
    {
        $request->validate([
            'product_data' => 'required|string',
            'total_pay' => 'required',
            'total_price' => 'required',
            'is_member' => 'required|in:yes,no',
            'no_telp' => 'nullable|string',
        ]);
    
        $newMember = false;
        $products = json_decode($request->input('product_data'), true);
        $totalPay = $request->input('total_pay');
        $totalPrice = $request->input('total_price');
        
        if ($request->is_member === 'yes') {
            $customer = Customer::where('no_telp', $request->no_telp)->first();
            
            if (!$customer) {
                $customer = Customer::create([
                    'no_telp' => $request->no_telp,
                    'name' => '',
                    'poin' => 0
                ]);
    
                $newMember = Sale::where('customer_id', $customer->id)->doesntExist();
            }
    
            return view('staff.sale.member', compact('customer', 'products', 'totalPrice', 'totalPay', 'newMember'));
        }
    
        return $this->store($request);
    }    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $products = json_decode($request->input('product_data'), true);
        $totalPay = $request->input('total_pay');
        $totalPrice = $request->input('total_price');
        $addPoint = 0;
    
        if ($totalPay < $totalPrice) {
            return back()->with('error', 'Jumlah bayar tidak boleh kurang dari total harga.');
        }
    
        $isMember = $request->is_member === 'yes';
        $customer = $isMember ? Customer::where('no_telp', $request->no_telp)->first() : Customer::find(1);
    
        if ($isMember) {
            if ($request->use_poin === "on") {
                $totalPrice -= $request->poin;
                $customer->decrement('poin', $request->poin);
            } else {
                $addPoint = $totalPrice * 0.01;
                $customer->increment('poin', $addPoint);
            }
    
            $customer->update([
                'name' => $request->name,
                'poin' => $customer->poin,
            ]);
        }
    
        $sale = Sale::insertGetId([
            'sale_date' => now(),
            'total_price' => $totalPrice,
            'total_pay' => $totalPay,
            'total_return' => $totalPay - $totalPrice,
            'customer_id' => $customer->id,
            'user_id' => Auth::user()->id,
            'poin' => $addPoint ?? 0,
            'total_poin' => $customer->poin,
        ]);
    
        foreach ($products as $product) {
            DetailSale::create([
                'sale_id' => $sale,
                'product_id' => $product['id'],
                'amount' => $product['quantity'],
                'sub_total' => $product['subtotal'],
            ]);
        
            Product::where('id', $product['id'])->decrement('stock', $product['quantity']);
        }

        $sales = Sale::with('customer', 'user', 'detailSales.product')->where('id', $sale)->first();
        return view('staff.sale.invoice', compact('sales'));
    }

    public function generatePdf($id)
    {
        $sale = Sale::with('customer', 'user', 'detailSales.product')->find($id);
        $pdf = Pdf::loadView('staff.sale.invoice_detail', ['sale' => $sale]);
        return $pdf->download('invoice.pdf');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sale $sale)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sale $sale)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Sale $sale)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Sale $sale)
    {
        //
    }

    public function exportExcel(Request $request)
    {
        $days = $request->query('date_export', null);
        $month = $request->query('month_export', null);
        $year = $request->query('year_export', null);
        return Excel::download(new SalesExport($days, $month, $year), 'sales.xlsx');
    }
}
