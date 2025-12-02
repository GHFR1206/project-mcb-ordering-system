<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use App\Models\Product;
use Illuminate\Support\Facades\Storage as FacadesStorage;

class ProductController extends Controller
{
    public function index () {
        $product = Product::with('category')->get();
        return view('admin.products.index', compact('product'));
    }

    public function create() {
        $category = Category::all();
        return view('admin.products.form', compact('category'));
    }

    public function store(StoreProductRequest $request){
        $data = $request->validated();
        if($request->hasFile('image')){
            $data['image'] = $request->file('image')->store('product_images','public');
        }
        $newProduct = Product::create($data);

        return redirect()->route('products.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit(Product $product){
        $category = Category::all();
        return view('admin.products.form', compact('product', 'category'));
    }

    public function update(UpdateProductRequest $request, Product $product){
        $data = $request->validated();
        if ($request->hasFile('image')) {
            if ($product->image && FacadesStorage::disk('public')->exists($product->image)) {
                FacadesStorage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products_images', 'public');
        };
        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Menu berhasil diperbarui!');
    }

    public function delete(Product $product){
        // dd($product);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'Data berhasil dihapus!');
    }
}
