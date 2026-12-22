<?php

namespace App\Http\Resources;

use App\Models\WebhookRequest;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin WebhookRequest */
class WebhookRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'method' => $this->method,
            'path' => $this->path,
            'query_string' => $this->query_string,
            'headers' => $this->headers,
            'body' => $this->body,
            'body_encoding' => $this->body_encoding,
            'size' => $this->size,
            'ip' => $this->ip,
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
