<?php

namespace App\Http\Controllers;

use App\Http\Resources\EndpointResource;
use App\Models\Endpoint;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class EndpointController extends Controller
{
    public function store(Request $request): EndpointResource
    {
        $data = $request->validate(['name' => ['nullable', 'string', 'max:100']]);

        return new EndpointResource(Endpoint::create($data));
    }

    public function show(Endpoint $endpoint): EndpointResource
    {
        return new EndpointResource($endpoint);
    }

    public function destroy(Endpoint $endpoint): Response
    {
        $endpoint->delete();

        return response()->noContent();
    }
}
