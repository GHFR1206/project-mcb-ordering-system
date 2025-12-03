<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request){
      
        $query = Order::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                ->orWhere('customer_email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $sortColumn = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');

        $allowedSorts = ['order_number', 'total_amount', 'status', 'created_at'];

        if (in_array($sortColumn, $allowedSorts)) {
            $query->orderBy($sortColumn, $sortDirection);
        } else {
            $query->latest();
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order){
        return view('admin.orders.detail', compact('order'));
    }

    public function edit(Order $order){
        $products = Product::all();
        $order->load('items');
        return view('admin.orders.form', compact('order','products'));
    }

    public function update(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required',
            'customer_email' => 'required|email',
            'items' => 'required|array',
        ]);

        DB::beginTransaction();
        try {
            $order->update([
                'status' => $request->status,
                'customer_email' => $request->customer_email,
                'dining_option' => $request->dining_option,
            ]);

            $order->items()->delete();

            $newSubtotal = 0;
            $itemsToInsert = [];


            foreach ($request->items as $itemData) {
                if (isset($itemData['product_id']) && isset($itemData['quantity']) && $itemData['quantity'] > 0) {
                    
                    $product = Product::find($itemData['product_id']);
                    
                    if ($product) {
                        $qty = (int) $itemData['quantity'];
                        $price = $product->price;
                        $lineTotal = $price * $qty;
                        $newSubtotal += $lineTotal;

                        $itemsToInsert[] = [
                            'order_id' => $order->id,
                            'product_id' => $product->id,
                            'unit_price' => $price,
                            'quantity' => $qty,
                            'subtotal' => $lineTotal,
                        ];
                    }
                }
            }

            if (count($itemsToInsert) > 0) {
                OrderItem::insert($itemsToInsert);
            }

            $newTax = $newSubtotal * 0.10;
            $newTotal = $newSubtotal + $newTax;

            $order->update([
                'subtotal' => $newSubtotal,
                'tax' => $newTax,
                'total_amount' => $newTotal
            ]);

            DB::commit();
            return redirect()->route('order.show', $order->id)
                ->with('success', 'Pesanan berhasil diperbarui!');

        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Gagal update: ' . $e->getMessage());
        }
    }
}
