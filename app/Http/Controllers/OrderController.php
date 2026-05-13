<?php

namespace App\Http\Controllers;

use App\Models\Deal;      // ✅ used for buyerOrders, sellerOrders, show
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // Buyer: see their orders
    public function buyerOrders()
    {
        $orders = Deal::with([
            'offer:id,price,delivery_days,description',
            'seller:id,name',
            'dealRequest:id,title,budget',
        ])
        ->where('buyer_id', Auth::id())
        ->latest()
        ->get();

        return response()->json($orders);
    }

    // Seller: see their orders
    public function sellerOrders()
    {
        $orders = Deal::with([
            'offer:id,price,delivery_days,description',
            'buyer:id,name',
            'dealRequest:id,title,budget',
        ])
        ->where('seller_id', Auth::id())
        ->latest()
        ->get();

        return response()->json($orders);
    }

    // Get single order
    public function show($id)
    {
        $order = Deal::with([
            'offer:id,price,delivery_days,description',
            'buyer:id,name',
            'seller:id,name',
            'dealRequest:id,title,budget',
        ])->findOrFail($id);

        return response()->json($order);
    }

    // Seller: update order status
    public function updateStatus(Request $request, $id)
    {
        $order = Deal::where('id', $id)           // ✅ was Order:: — wrong model
            ->where('seller_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'status' => 'required|in:pending,delivered,cancelled', // ✅ guard bad values
        ]);

        $order->update(['status' => $request->status]);

        return response()->json(['message' => 'Order updated', 'order' => $order]);
    }

    // Buyer: confirm payment → seller earns the money
public function confirmPayment($id)
{
    $order = Deal::with('offer')
        ->where('id', $id)
        ->where('buyer_id', Auth::id())   // ✅ only the buyer can confirm
        ->firstOrFail();

    if ($order->status === 'paid') {
        return response()->json(['message' => 'Payment already confirmed'], 400);
    }

    $amount = $order->offer->price;      // 💰 get the amount from the offer

    // Update order status
    $order->update(['status' => 'paid']);

    // Increment seller earnings
    $order->seller()->increment('earnings', $amount);

    return response()->json([
        'message' => 'Payment confirmed. Seller has been credited.',
        'amount'  => $amount,
    ]);
}
}