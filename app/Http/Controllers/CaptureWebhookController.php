<?php

namespace App\Http\Controllers;

use App\Models\Endpoint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CaptureWebhookController extends Controller
{
    public function __invoke(Request $request, Endpoint $endpoint, ?string $path = null): JsonResponse
    {
        $body = $request->getContent();

        abort_if(strlen($body) > config('webhooks.max_body_bytes'), 413, 'Payload too large.');

        // Binary bodies cannot be stored in a text column, so they are kept as base64.
        $isText = mb_check_encoding($body, 'UTF-8');

        $captured = $endpoint->webhookRequests()->create([
            'method' => $request->method(),
            'path' => $path,
            'query_string' => $request->server('QUERY_STRING') ?: null,
            'headers' => $this->headers($request),
            'body' => $isText ? $body : base64_encode($body),
            'body_encoding' => $isText ? 'utf-8' : 'base64',
            'size' => strlen($body),
            'ip' => $request->ip(),
        ]);

        return response()->json(['id' => $captured->id, 'message' => 'Webhook received.']);
    }

    /** @return array<string, string> */
    private function headers(Request $request): array
    {
        return collect($request->headers->all())
            ->map(fn (array $values, string $name) => in_array($name, config('webhooks.redacted_headers'), true)
                ? '[redacted]'
                : mb_scrub(implode(', ', $values), 'UTF-8'))
            ->all();
    }
}
