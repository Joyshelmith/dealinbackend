<?php

namespace App\Http\Controllers;

use App\Models\Deal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DealController extends Controller
{
    // Seller: browse all open deals
    public function index()
    {
        $deals = Deal::with('buyer:id,name')
            ->withCount('offers')
            ->where('status', 'open')
            ->latest()
            ->get();

        return response()->json($deals);
    }

    // Buyer: their own deals
    public function myDeals()
    {
        $deals = Deal::with('buyer:id,name')
            ->withCount('offers')
            ->where('buyer_id', Auth::id())
            ->latest()
            ->get();

        return response()->json($deals);
    }

    // Single deal with offers
    public function show($id)
    {
        $deal = Deal::with(['buyer:id,name', 'offers.seller:id,name'])
            ->withCount('offers')
            ->findOrFail($id);

        return response()->json($deal);
    }

    // Buyer: post a deal
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category'    => 'required|string',
            'budget'      => 'required|numeric',
            'description' => 'required|string',
            'deadline'    => 'nullable|date',
        ]);

        $deal = Deal::create([
            'buyer_id'    => Auth::id(),
            'title'       => $request->title,
            'category'    => $request->category,
            'budget'      => $request->budget,
            'description' => $request->description,
            'deadline'    => $request->deadline,
            'status'      => 'open',
        ]);

        return response()->json($deal, 201);
    }

    // Buyer: delete their deal
    public function destroy($id)
    {
        $deal = Deal::where('id', $id)
            ->where('buyer_id', Auth::id())
            ->firstOrFail();

        $deal->delete();

        return response()->json(['message' => 'Deal deleted']);
    }
}