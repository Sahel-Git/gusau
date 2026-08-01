<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\QuoteRequest;

class MyQuoteRequestController extends Controller
{
    public function index()
    {
        $quoteRequests = QuoteRequest::where('user_id', auth()->id())
            ->withCount('responses')
            ->latest()
            ->get();

        return view('user.quotes.index', compact('quoteRequests'));
    }

    public function show(QuoteRequest $quoteRequest)
    {
        if ($quoteRequest->user_id !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $quoteRequest->loadCount('responses');
        $quoteRequest->load(['responses.vendor.store']);

        return view('user.quotes.show', compact('quoteRequest'));
    }
}
