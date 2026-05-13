<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\DealRequest;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PaymentController extends Controller
{
    // Buyer: initiate payment
    public function store(Request $request)
    {
        $request->validate([
            'deal_request_id' => 'required|exists:deal_requests,id',
            'method'          => 'required|in:mpesa,bank,cash',
        ]);

        $dealRequest = DealRequest::with('acceptedOffer')->findOrFail($request->deal_request_id);

        if ($dealRequest->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        if (!$dealRequest->acceptedOffer) {
            return response()->json(['message' => 'No accepted offer found'], 422);
        }

        // Get the Deal record linked to this DealRequest
        $deal = Deal::where('deal_request_id', $dealRequest->id)->first();

        if (!$deal) {
            return response()->json(['message' => 'Deal record not found'], 422);
        }

        // No duplicate confirmed payments
        $existing = Payment::where('deal_id', $deal->id)
            ->where('buyer_id', Auth::id())
            ->where('status', 'confirmed')
            ->first();

        if ($existing) {
            return response()->json(['message' => 'Already paid'], 422);
        }

        $payment = Payment::create([
            'deal_id'   => $deal->id,
            'buyer_id'  => Auth::id(),
            'seller_id' => $dealRequest->acceptedOffer->user_id,
            'amount'    => $dealRequest->acceptedOffer->price,
            'method'    => $request->method,
            'status'    => 'pending',
            'reference' => strtoupper(Str::random(10)),
        ]);

        return response()->json(['data' => $payment], 201);
    }

    
    public function confirm($id)
{
    $payment = Payment::where('id', $id)
        ->where('buyer_id', Auth::id())
        ->firstOrFail();

    $payment->update(['status' => 'confirmed']);

    // ✅ Get deal_request_id via Deal, then update Order
    $deal = Deal::find($payment->deal_id);

    if ($deal) {
        \App\Models\Order::where('deal_request_id', $deal->deal_request_id)
            ->update(['status' => 'confirmed']);
    }

    return response()->json(['message' => 'Payment confirmed', 'payment' => $payment]);
}
    
    public function show($dealRequestId)
    {
        $deal = Deal::where('deal_request_id', $dealRequestId)->first();

        if (!$deal) {
            return response()->json(null);
        }

        $payment = Payment::where('deal_id', $deal->id)
            ->where('buyer_id', Auth::id())
            ->latest()
            ->first();

        return response()->json($payment);
    }
}