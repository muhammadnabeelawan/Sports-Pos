<?php

namespace App\Http\Controllers\POS_API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class POSController extends Controller
{
    public function createSale(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'store_id' => 'required|exists:stores,id',
            'items' => 'required|array',
            'total_amount' => 'required|numeric',
            'paid_amount' => 'required|numeric',
        ]);

        $order = \App\Models\Order::create([
            'customer_id' => $request->customer_id,
            'store_id' => $request->store_id,
            'order_number' => 'ORD-' . time(),
            'total_amount' => $request->total_amount,
            'paid_amount' => $request->paid_amount,
            'status' => 'completed',
            'type' => 'pos',
        ]);

        foreach ($request->items as $item) {
            \App\Models\OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'variant_id' => $item['variant_id'] ?? null,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);

            // Update stock
            $stock = \App\Models\Stock::where('store_id', $request->store_id)
                ->where('product_id', $item['product_id'])
                ->where('variant_id', $item['variant_id'] ?? null)
                ->first();

            if ($stock) {
                $stock->decrement('quantity', $item['quantity']);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Sale created successfully',
            'order' => $order
        ]);
    }
}
