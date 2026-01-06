<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function create()
    {
        $productId = request()->query('product');
        $product = $productId ? Product::find($productId) : null;
        return view('createOrder',compact('product'));
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'payment_method' => ['required', 'string', 'max:100'],
            'quantity' =>  ['nullable', 'integer', 'min:1'],
        ]);

        $product = Product::findOrFail($data['product_id']);
        $qty = $data['quantity'] ?? 1;
        $unitPrice = $product->price;
        $data['total'] = $unitPrice * $qty;


        Order::create($data);

        return redirect()->route('store')->with('success', 'Order placed successfully!');
    }
}
