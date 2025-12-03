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
    public function index (Request $request) {
      
        $categories = Category::all();

        $query = Product::with('category');
        // dd($query);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('status')) {
            $isActive = $request->status == 'active' ? 1 : 0;
            $query->where('is_available', $isActive);
        }

        $sortColumn = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        $allowedSorts = ['name', 'category_id', 'price', 'is_available', 'created_at'];
        
        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy($sortColumn, $sortDirection);
        }

        $products = $query->get();
    
        return view('admin.products.index', compact('products', 'categories'));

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
        
        Product::create($data);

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
