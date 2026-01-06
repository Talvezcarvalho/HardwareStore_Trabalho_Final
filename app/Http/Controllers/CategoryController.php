<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CategoryController extends Controller

{
    //
    public function create()
{
    return view('createCategory');
}
public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255','unique:categories,name'],
        ]);

        $data['slug'] = Str::slug($data['name']);

        // Garante slug único
        $base = $data['slug'];
        $count = 1;
        while (Category::where('slug', $data['slug'])->exists()) {
            $data['slug'] = $base . '-' . $count++;
        }

        Category::create($data);

        return redirect()->route('store')->with('success', 'Categoria cadastrada.');
    }

}
