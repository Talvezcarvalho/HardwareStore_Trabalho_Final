<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports');
    }

    public function sales(Request $request)
    {
        $data = Order::with('product')
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count, SUM(total) as revenue')
            ->groupBy('date')
            ->orderByDesc('date')
            ->get();

        return response()->json($data);
    }

    public function topProducts(Request $request)
    {
        $data = Order::with('product')
            ->select('product_id', DB::raw('SUM(quantity) as qty_sold'), DB::raw('SUM(total) as revenue'))
            ->groupBy('product_id')
            ->orderByDesc('qty_sold')
            ->limit(10)
            ->get()
            ->map(fn($o) => [
                'product' => $o->product->name,
                'qty_sold' => $o->qty_sold,
                'revenue' => number_format($o->revenue, 2, ',', '.')
            ]);

        return response()->json($data);
    }

    public function salesByCustomer(Request $request)
    {
        $data = Order::selectRaw('customer_name, customer_email, COUNT(*) as orders, SUM(total) as total_spent')
            ->groupBy('customer_name', 'customer_email')
            ->orderByDesc('total_spent')
            ->get();

        return response()->json($data);
    }

    public function salesByPaymentMethod(Request $request)
    {
        $data = Order::selectRaw('payment_method, COUNT(*) as orders, SUM(total) as revenue')
            ->groupBy('payment_method')
            ->orderByDesc('revenue')
            ->get();

        return response()->json($data);
    }

    public function revenueByCategory(Request $request)
    {
        $data = Category::with('products.orders')
            ->get()
            ->map(function($cat) {
                $revenue = $cat->products->sum(fn($p) => $p->orders->sum('total'));
                return [
                    'category' => $cat->name,
                    'revenue' => number_format($revenue, 2, ',', '.')
                ];
            })
            ->filter(fn($c) => $c['revenue'] > 0)
            ->sortByDesc('revenue')
            ->values();

        return response()->json($data);
    }
}
