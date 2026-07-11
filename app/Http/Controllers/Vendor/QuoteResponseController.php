<?php

namespace App\Http\Controllers\Vendor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuoteRequest;
use App\Models\QuoteResponse;

class QuoteResponseController extends Controller
{
    public function index()
    {
        $quoteRequests = QuoteRequest::where('status', 'pending')
            ->latest()
            ->get();

        return view('vendor.quotes.index', compact('quoteRequests'));
    }

    public function create(QuoteRequest $quoteRequest)
    {
        return view('vendor.quotes.respond', compact('quoteRequest'));
    }

    public function store(Request $request, QuoteRequest $quoteRequest)
    {
        $vendorId = auth()->id();

        $existingResponse = QuoteResponse::where('quote_request_id', $quoteRequest->id)
            ->where('vendor_id', $vendorId)
            ->exists();

        if ($existingResponse) {
            return redirect()->route('vendor.quotes.index')->with('error', 'You have already submitted a response for this quote request.');
        }

        $validated = $request->validate([
            'price' => 'required|numeric|min:0',
            'estimated_days' => 'required|integer|min:1',
            'proposal' => 'required|string|max:3000',
            'warranty' => 'nullable|string|max:255',
        ]);

        QuoteResponse::create([
            'quote_request_id' => $quoteRequest->id,
            'vendor_id' => $vendorId,
            'price' => $validated['price'],
            'status' => 'pending',
            'details' => [
                'estimated_days' => $validated['estimated_days'],
                'proposal' => $validated['proposal'],
                'warranty' => $validated['warranty'] ?? null,
            ],
        ]);

        if ($quoteRequest->status === 'pending') {
            $quoteRequest->update(['status' => 'active']);
        }

        return redirect()->route('vendor.quotes.index')->with('success', 'Your quote response has been submitted successfully.');
    }
}
