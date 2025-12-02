<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class MainpageController extends Controller
{
    public function index(){
        $product = Product::all();
        $category = Category::all();
        return view('mainpage', compact('product', 'category'));
    }

    public function dashboard(){
        return view('admin.dashboard');
    }
}
