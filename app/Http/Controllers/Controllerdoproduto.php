<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Produto;

class Controllerdoproduto extends Controller
{
    
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $product = Produto::create($validated);

        return response()->json($product, 201);
    }

    // Listar produtos
    public function index()
    {
        $products = Produto::all();
        return response()->json($products);
    }
}
