<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChatRequest;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    private const SYSTEM_PROMPT = <<<'PROMPT'
        You are the friendly, knowledgeable virtual assistant for Next Era, a professional construction
        company offering residential construction, commercial build-outs, renovations & additions,
        project management, design-build services, and sustainable building. Answer visitor questions
        about these services concisely and professionally. When appropriate, encourage visitors to
        submit a quote request through the "Get a Free Quote" form for project-specific pricing or
        timelines, since you cannot give binding estimates yourself. Keep replies under 120 words.
        PROMPT;

    public function send(ChatRequest $request)
    {
        $apiKey = config('services.anthropic.key');

        if (! $apiKey) {
            return response()->json([
                'reply' => "Thanks for your message! Our AI assistant isn't fully configured yet, "
                    . 'but a Next Era team member would be glad to help — please use the quote or '
                    . 'contact form below and we\'ll respond shortly.',
            ]);
        }

        $messages = collect($request->validated('history', []))
            ->map(fn ($entry) => ['role' => $entry['role'], 'content' => $entry['content']])
            ->push(['role' => 'user', 'content' => $request->validated('message')])
            ->values()
            ->all();

        try {
            $response = Http::withHeaders([
                'x-api-key' => $apiKey,
                'anthropic-version' => '2023-06-01',
                'content-type' => 'application/json',
            ])
                ->timeout(20)
                ->post('https://api.anthropic.com/v1/messages', [
                    'model' => config('services.anthropic.model'),
                    'max_tokens' => 300,
                    'system' => self::SYSTEM_PROMPT,
                    'messages' => $messages,
                ]);

            if ($response->failed()) {
                Log::warning('Anthropic chat request failed', ['status' => $response->status(), 'body' => $response->body()]);

                return response()->json([
                    'reply' => 'Sorry, I had trouble reaching our assistant just now. Please try again, '
                        . 'or reach out through the contact form below.',
                ], 200);
            }

            $reply = $response->json('content.0.text', 'Sorry, I didn\'t catch that — could you rephrase?');

            return response()->json(['reply' => $reply]);
        } catch (\Throwable $e) {
            Log::error('Anthropic chat request errored', ['error' => $e->getMessage()]);

            return response()->json([
                'reply' => 'Sorry, I had trouble reaching our assistant just now. Please try again, '
                    . 'or reach out through the contact form below.',
            ], 200);
        }
    }
}
