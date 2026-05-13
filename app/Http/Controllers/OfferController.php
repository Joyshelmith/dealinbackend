<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use App\Models\Offer;
use App\Models\DealRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OfferController extends Controller
{
    // All offers (admin use)
    public function index()
    {
        $offers = Offer::with(['seller:id,name', 'dealRequest:id,title'])
            ->latest()
            ->get();
        return response()->json($offers);
    }

    // Single offer
    public function show($id)
    {
        $offer = Offer::with(['seller:id,name', 'dealRequest:id,title,budget'])
            ->findOrFail($id);
        return response()->json($offer);
    }

    // All offers for a specific deal request (buyer sees these)
    public function readOffersForRequest($requestId)
    {
        $offers = Offer::with('seller:id,name')
            ->where('deal_request_id', $requestId)
            ->latest()
            ->get();
        return response()->json($offers);
    }

    // Seller: see all their submitted offers
    public function myOffers()
    {
        $offers = Offer::with('dealRequest:id,title,budget,status')
            ->where('user_id', Auth::id())
            ->latest()
            ->get();
        return response()->json($offers);
    }

    // Seller: submit an offer on a deal request
    public function store(Request $request)
    {
        $request->validate([
            'deal_request_id' => 'required|exists:deal_requests,id',
            'price'           => 'required|numeric',
            'description'     => 'required|string',
            'delivery_days'   => 'required|integer|min:1',
        ]);

        // Prevent duplicate offers from same seller
        $existing = Offer::where('deal_request_id', $request->deal_request_id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existing) {
            return response()->json([
                'message' => 'You have already submitted an offer on this deal'
            ], 422);
        }

        $offer = Offer::create([
            'deal_request_id' => $request->deal_request_id,
            'user_id'         => Auth::id(),
            'price'           => $request->price,
            'description'     => $request->description,
            'delivery_days'   => $request->delivery_days,
            'status'          => 'pending',
        ]);

        return response()->json($offer->load('seller:id,name'), 201);
    }

    // Seller: update their offer
    public function update(Request $request, $id)
    {
        $offer = Offer::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'price'         => 'sometimes|numeric',
            'description'   => 'sometimes|string',
            'delivery_days' => 'sometimes|integer|min:1',
        ]);

        $offer->update($request->only(['price', 'description', 'delivery_days']));

        return response()->json($offer);
    }

    // Seller: delete their offer
    public function destroy($id)
    {
        $offer = Offer::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();
        $offer->delete();
        return response()->json(['message' => 'Offer deleted']);
    }

    // Buyer: accept an offer → creates a deal
    public function accept($id)
    {
        $offer = Offer::with('dealRequest')->findOrFail($id);

        // Make sure the buyer owns this deal request
        if ($offer->dealRequest->user_id !== Auth::id()) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        // Accept this offer
        $offer->update(['status' => 'accepted']);

        // Reject all other offers on the same deal request
        Offer::where('deal_request_id', $offer->deal_request_id)
            ->where('id', '!=', $offer->id)
            ->update(['status' => 'rejected']);

        // Close the deal request
        $offer->dealRequest->update(['status' => 'accepted']);

        // Create the deal (order)
        $deal = Deal::create([
            'deal_request_id' => $offer->deal_request_id,
            'offer_id'        => $offer->id,
            'buyer_id'        => Auth::id(),
            'seller_id'       => $offer->user_id,
        ]);

        return response()->json($deal, 201);
    }
}