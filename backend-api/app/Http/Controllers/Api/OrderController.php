<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();

        try {

            $product = Product::lockForUpdate()
                ->findOrFail($request->product_id);

            if ($product->stock_quantity < $request->quantity) {
                return response()->json([
                    'message' => 'Not enough stock'
                ], 422);
            }

            $total = $product->price_cents * $request->quantity;

            $order = Order::create([
                'order_number' => 'ORD-' . time(),
                'total_amount_cents' => $total,
                'status' => 'completed'
            ]);

            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'quantity' => $request->quantity,
                'price_at_purchase_cents' => $product->price_cents
            ]);

            $product->decrement(
                'stock_quantity',
                $request->quantity
            );

            DB::commit();

            return response()->json([
                'message' => 'Order placed successfully',
                'order' => $order
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

  public function summary()
{
    $topProduct = DB::table('order_items')
        ->join('products', 'order_items.product_id', '=', 'products.id')
        ->select(
            'products.name',
            DB::raw('SUM(order_items.quantity) as total_sold')
        )
        ->groupBy('products.id', 'products.name')
        ->orderByDesc('total_sold')
        ->first();

    return response()->json([
        'total_orders' => Order::count(),
        'total_sales' => Order::sum('total_amount_cents'),
        'top_selling_product' => $topProduct?->name,
        'units_sold' => $topProduct?->total_sold
    ]);
}
}