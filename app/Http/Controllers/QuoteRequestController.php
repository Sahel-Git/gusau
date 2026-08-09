<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuoteRequest;

class QuoteRequestController extends Controller
{
    public function create()
    {
        return view('request-quote');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_type' => 'required|in:home,business,institution,installer,other',
            'location' => 'required|string|max:255',
            'need' => 'required|string|max:255',
            'budget' => 'nullable|string|max:100',
            'description' => 'required|string|max:3000',
        ]);

        $quoteRequest = QuoteRequest::create([
            'user_id' => auth()->id(),
            'title' => $validated['need'],
            'location' => $validated['location'],
            'status' => 'pending',
            'details' => [
                'customer_type' => $validated['customer_type'],
                'need' => $validated['need'],
                'budget' => $validated['budget'] ?? null,
                'description' => $validated['description'],
            ],
        ]);

        \App\Events\QuoteRequestSubmitted::dispatch($quoteRequest);

        return redirect()->route('quote.request')->with('success', 'Your quote request has been submitted successfully.');
    }
}
