<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(){
        $products = Product::latest()->paginate(10);
        return view('product', compact('products'));
    }

    public function viewCreate(){
        return view('prductCreate');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|min:3',
            'harga' => 'required|numeric'
        ]);

        Product::create($request->all());
        
        return redirect()->route('products.index')->with('success', 'Tersimpan!');
    }

    public function viewUpdate($id){
        $product = Product::find($id);
        return view('productUpdate', compact('product'));
    }

    public function update($id, Request $request){
        $request->validate([
            'name'  => 'required|min:3',
            'harga' => 'required|numeric'
        ]);
        $product = Product::find($id);
        $product->update($request->all());
        return redirect()->route('products.index')->with('success', 'Tersimpan!');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success', 'Terhapus!');
    }
}
