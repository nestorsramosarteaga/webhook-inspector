<?php

namespace App\Http\Controllers;

use App\Http\Resources\WebhookRequestResource;
use App\Models\Endpoint;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class WebhookRequestController extends Controller
{
    public function index(Request $request, Endpoint $endpoint): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'method' => ['nullable', 'string', 'in:GET,POST,PUT,PATCH,DELETE'],
        ]);

        $requests = $endpoint->webhookRequests()
            ->when($filters['method'] ?? null, fn ($query, $method) => $query->where('method', $method))
            ->latest('id')
            ->paginate(25)
            ->withQueryString();

        return WebhookRequestResource::collection($requests);
    }
}
