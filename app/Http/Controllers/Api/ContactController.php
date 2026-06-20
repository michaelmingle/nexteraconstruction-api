<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Models\ContactSubmission;

class ContactController extends Controller
{
    public function store(ContactRequest $request)
    {
        $contact = ContactSubmission::create($request->validated());

        return response()->json([
            'message' => 'Thanks for reaching out — our team will get back to you within one business day.',
            'contact' => $contact,
        ], 201);
    }
}
