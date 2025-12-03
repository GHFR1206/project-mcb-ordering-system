<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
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

    public function checkout(Request $request){

        
        $jsonString = $request->cart_data;
        $items = json_decode($jsonString, true);
        if(empty($items)) {
            return back()->with('error', 'Keranjang belanja kosong!');
        }
        $customer_email = $request->customer_email;
        $dining_option = $request->dining_option;
        $note = $request->note;

        $subtotal = 0;
        $itemsToInsert = [];

        foreach($items as $item){
            $product = Product::find($item['id']);
            if(!$product) continue;

            $totalLine = $product->price * $item['quantity'];
            $subtotal += $totalLine;

            $itemsToInsert[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'unit_price' => $product->price,
                'quantity' => $item['quantity'],
                'subtotal' => $totalLine,
            ];
        }

        $tax = $subtotal * 0.10;
        $grandTotal = $subtotal + $tax;

        $latestOrder = Order::count();
        
        $orderInteger = str_pad($latestOrder + 1, 3, '0', STR_PAD_LEFT);
        $orderNumber = "ORD-".Carbon::now()->format('Ymd') . $orderInteger;
        $subtotal =

        $order = Order::create([
            'order_number' => $orderNumber,
            'customer_email' => $customer_email,
            'dining_option' => $dining_option,
            'customer_email' => $customer_email,
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total_amount' => $grandTotal,
            'status' => 'pending',
            'note' => $note,
        ]);

        $order->items()->createMany($itemsToInsert);

        return redirect()->route('mainpage.completed', $order->id);
    }

    public function completed(Order $order){
        return view('completed', compact('order'));
    }
}
