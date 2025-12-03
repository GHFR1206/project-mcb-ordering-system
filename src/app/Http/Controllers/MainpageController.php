<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MainpageController extends Controller
{
    public function index(){
        $product = Product::all();
        $category = Category::all();
        return view('mainpage', compact('product', 'category'));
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

    public function dashboard(){
        $today = Carbon::today();

        $todayRevenue = Invoice::whereDate('created_at', $today)->sum('amount_paid');
        $todayOrders = Order::whereDate('created_at', $today)->count();
        $totalMenu = Product::where('is_available', true)->count();
        // Hitung total pelanggan unik berdasarkan email di tabel orders
        $totalCustomers = Order::distinct('customer_email')->count('customer_email');

        // 2. GRAFIK PENJUALAN (7 Hari Terakhir)
        $chartLabels = [];
        $chartData = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $chartLabels[] = $date->format('d M'); // Label: 01 Dec
            
            // Ambil sum amount_paid dari invoice pada tanggal tersebut
            $sum = Invoice::whereDate('created_at', $date->format('Y-m-d'))->sum('amount_paid');
            $chartData[] = $sum;
        }

        // 3. MENU TERLARIS (Top 5 dari order_items)
        $topProducts = OrderItem::select('product_id', DB::raw('SUM(quantity) as total_qty'))
        ->with('product') // Load relasi ke tabel products
        ->groupBy('product_id')
        ->orderByDesc('total_qty')
        ->limit(5)
        ->get();

        // 4. PESANAN TERBARU (5 Transaksi Terakhir)
        $recentOrders = Order::latest()->limit(5)->get();

        return view('admin.dashboard', compact(
            'todayRevenue', 'todayOrders', 'totalMenu', 'totalCustomers',
            'chartLabels', 'chartData', 
            'topProducts', 'recentOrders'
        ));
    }
}
