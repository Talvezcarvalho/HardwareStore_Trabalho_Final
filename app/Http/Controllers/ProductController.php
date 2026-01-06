<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{

    public function publicList()
    {
        $products = Product::with('category')->orderBy('name')->get();
        return view('mainPage', compact('products'));
    }

    public function index()
    {
        $products = Product::with('category')->latest()->paginate(12);
        return view('listProduct', compact('products'));
    }

     public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('createProduct', compact('categories'));
    }

    public function store(Request $request)
    {
        $dados = $request->validate([
            'code' => ['required','string','max:50','unique:products,code'],
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'price' => ['required','numeric','min:0'],
            'category_id' => ['nullable','exists:categories,id'],
        ]);

        Product::create($dados);

        return redirect()->route('store')->with('success','Produto cadastrado.');
    }
    public function edit(Product $product)
    {
        $categories = Category::orderBy('name')->get();
        return view('productsEdit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $dados = $request->validate([
            'code' => ['required','string','max:50','unique:products,code,'.$product->id],
            'name' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'image_url' => ['nullable','url','max:500'],
            'price' => ['required','numeric','min:0'],
            'category_id' => ['nullable','exists:categories,id'],
        ]);

        $product->update($dados);

        return redirect()->route('store')->with('success','Produto atualizado.');
    }

    public function destroy(Product $product)
    {
        $product->delete();
        return redirect()->route('store')->with('success','Produto excluído.');
    }
}
