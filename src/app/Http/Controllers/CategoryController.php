<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCategoryRequest;
use App\Http\Requests\UpdateCategoryRequest;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index (Request $request){
        $query = Category::with('products');
        // dd($query);

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $isActive = $request->status == 'active' ? 1 : 0;
            $query->where('is_active', $isActive);
        }

        $sortColumn = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');

        $allowedSorts = ['name', 'is_active', 'created_at'];
        
        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy($sortColumn, $sortDirection);
        }

        $categories = $query->get();
    
        return view('admin.categories.index', compact('categories'));
    }

    public function create (){
        return view('admin.categories.form');
    }

    public function store (StoreCategoryRequest $request){
        $data = $request->validated();
        if($request->hasFile('image')){
            $data['image'] = $request->file('image')->store('categories_images','public');
        }
        
        Category::create($data);

        return redirect()->route('category.index')->with('success', 'Data berhasil ditambahkan!');
    }

    public function edit(Category $category)
    {
        return view('admin.categories.form', compact('category'));
    }

    public function update(UpdateCategoryRequest $request, Category $category)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }
            
            $data['image'] = $request->file('image')->store('categories_images', 'public');
        }

        $category->update($data);

        return redirect()->route('category.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function delete(Category $category)
    {
        if ($category->image && Storage::disk('public')->exists($category->image)) {
            Storage::disk('public')->delete($category->image);
        }

        $category->delete();

        return redirect()->route('category.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
