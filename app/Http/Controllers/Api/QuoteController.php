<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuoteRequestFormRequest;
use App\Models\QuoteRequest;

class QuoteController extends Controller
{
    public function store(QuoteRequestFormRequest $request)
    {
        $quote = QuoteRequest::create($request->validated());

        return response()->json([
            'message' => 'Your quote request has been received. A Next Era project manager will follow up shortly.',
            'quote' => $quote,
        ], 201);
    }
}
