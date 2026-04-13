<?php

namespace App\Http\Controllers;

use App\Models\DetailSale;
use App\Models\Product;
use App\Models\Sale;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = User::count();
        $product = Product::count();
        $sale = Sale::count();

        if(Auth::user()->role == 'admin') {
            $dailySales = Sale::selectRaw('sale_date, COUNT(*) as total')
            ->whereMonth('sale_date', Carbon::now()->month)
            ->groupBy('sale_date')
            ->orderBy('sale_date')
            ->get();

        $productSales = DetailSale::select('product_id', DB::raw('SUM(amount) as total'))
            ->groupBy('product_id')
            ->with('product')
            ->get();
            
            return view('admin.dashboard', compact('user', 'product', 'sale', 'dailySales', 'productSales'));
        } else {
            return view('staff.dashboard', compact('user', 'product', 'sale'));
        }
    }
}
