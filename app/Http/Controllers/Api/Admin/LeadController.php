<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactSubmission;
use App\Models\QuoteRequest;

class LeadController extends Controller
{
    public function index()
    {
        return [
            'contacts' => ContactSubmission::latest()->get(),
            'quotes' => QuoteRequest::latest()->get(),
        ];
    }
}
