<?php

namespace App\Http\Controllers;

use App\Models\DealRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DealRequestController extends Controller
{
    // Public: all open deal requests (sellers browse)
    public function readAllDealRequests()
    {
        $requests = DealRequest::with([
            'buyer:id,name',
            'category:id,name',
        ])
        ->withCount('offers')
        ->where('status', 'open')
        ->latest()
        ->get();

        return response()->json($requests);
    }

    // Public: single deal request (with accepted offer + seller for chat)
    public function readDealRequest($id)
    {
        $request = DealRequest::with([
            'buyer:id,name',
            'category:id,name',
            'offers.seller:id,name',
        ])
        ->withCount('offers')
        ->findOrFail($id);

        // Attach accepted offer directly so Chat.vue can find the receiver
        $request->accepted_offer = $request->offers
            ->firstWhere('status', 'accepted');

        return response()->json($request);
    }

    // Buyer: get their own deal requests
    public function getMyDealRequests()
    {
        $requests = DealRequest::with([
            'buyer:id,name',
            'category:id,name',
        ])
        ->withCount('offers')
        ->where('user_id', Auth::id())
        ->latest()
        ->get();

        return response()->json($requests);
    }

    // Buyer: post a new deal request
    public function createDealRequest(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'category_id' => 'required|integer|exists:categories,id',
            'budget'      => 'required|numeric|min:1',
            'description' => 'required|string',
            'deadline'    => 'nullable|date|after:today',
        ]);

        $deal = DealRequest::create([
            'user_id'     => Auth::id(),
            'title'       => $request->title,
            'category_id' => $request->category_id,
            'budget'      => $request->budget,
            'description' => $request->description,
            'deadline'    => $request->deadline ?? null,
            'status'      => 'open',
        ]);

        return response()->json([
            'message' => 'Deal request posted successfully',
            'data'    => $deal->load('category:id,name'),
        ], 201);
    }

    // Buyer: update their deal request
    public function updateDealRequest(Request $request, $id)
    {
        $deal = DealRequest::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $request->validate([
            'title'       => 'sometimes|string|max:255',
            'category_id' => 'sometimes|integer|exists:categories,id',
            'budget'      => 'sometimes|numeric|min:1',
            'description' => 'sometimes|string',
            'deadline'    => 'nullable|date',
            'status'      => 'sometimes|in:open,closed,accepted',
        ]);

        $deal->update($request->only([
            'title', 'category_id', 'budget',
            'description', 'deadline', 'status',
        ]));

        return response()->json([
            'message' => 'Deal request updated',
            'data'    => $deal->load('category:id,name'),
        ]);
    }

    // Buyer: delete their deal request
    public function deleteDealRequest($id)
    {
        $deal = DealRequest::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $deal->delete();

        return response()->json(['message' => 'Deal request deleted']);
    }
}