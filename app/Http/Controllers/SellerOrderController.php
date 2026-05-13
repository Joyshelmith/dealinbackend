<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class SellerOrderController extends Controller
{
    /**
     * GET /api/seller/orders
     * Returns all orders where the authenticated user is the seller.
     */
    public function index()
    {
        $orders = Order::where('seller_id', auth()->id())
            ->with([
                'dealRequest',   // → deal_request (title, id)
                'offer',         // → offer (price, delivery_days)
                'buyer',         // → buyer (name)
            ])
            ->orderByDesc('created_at')
            ->get();

        return response()->json($orders);
    }

    /**
     * PATCH /api/seller/orders/{order}
     * Seller marks an order as delivered.
     */
    public function update(Request $request, Order $order)
    {
        // Ensure only the seller who owns this order can update it
        if ($order->seller_id !== auth()->id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $request->validate([
            'status' => 'required|in:delivered',
        ]);

        $order->update(['status' => $request->status]);

        return response()->json($order->load(['dealRequest', 'offer', 'buyer']));
    }
}