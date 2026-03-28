<?php

namespace App\Http\Controllers\SaleReport;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\OrderItem;
use App\Models\Order;




class OrderController extends Controller
{
    public function createOrder(Request $request)
{
    $user = auth()->user();

    $order = Order::create([
    'user_id' => $user->id,
    'order_date' => now(), // 👈 you already have this
    'status' => 'pending',
    'total_amount' => 0,  // calculate later
]);

    $total = 0;

    foreach ($request->items as $item) {
        $product = Product::find($item['product_id']);
        $subtotal = $product->price * $item['quantity'];

        $order->items()->create([
            'product_id' => $product->id,
            'quantity' => $item['quantity'],
            'price_per_unit' => $product->price,
            'subtotal' => $subtotal,
        ]);

        $total += $subtotal;
    }

    $order->total_amount = $total;
    $order->save();

    return response()->json(['message' => 'Order created', 'order' => $order], 201);
}

}
