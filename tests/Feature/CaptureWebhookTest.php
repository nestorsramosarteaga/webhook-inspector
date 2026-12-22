<?php

namespace Tests\Feature;

use App\Models\Endpoint;
use App\Models\WebhookRequest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CaptureWebhookTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_stores_the_request_exactly_as_received(): void
    {
        $endpoint = Endpoint::create();
        $body = '{ "order": 15,  "note": " keep spaces " }';

        $this->call('POST', "/api/hooks/{$endpoint->id}/orders/created?source=shop", server: [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_SIGNATURE' => 'abc123',
        ], content: $body)->assertOk();

        $stored = WebhookRequest::sole();
        $this->assertSame('POST', $stored->method);
        $this->assertSame('orders/created', $stored->path);
        $this->assertSame('source=shop', $stored->query_string);
        $this->assertSame($body, $stored->body);
        $this->assertSame(strlen($body), $stored->size);
        $this->assertSame('abc123', $stored->headers['x-signature']);
    }

    #[DataProvider('methods')]
    public function test_it_accepts_any_http_method(string $method): void
    {
        $endpoint = Endpoint::create();

        $this->call($method, "/api/hooks/{$endpoint->id}")->assertOk();

        $this->assertSame($method, WebhookRequest::sole()->method);
    }

    public static function methods(): array
    {
        return [['GET'], ['POST'], ['PUT'], ['PATCH'], ['DELETE']];
    }

    public function test_it_does_not_store_credentials(): void
    {
        $endpoint = Endpoint::create();

        $this->withToken('top-secret')->postJson("/api/hooks/{$endpoint->id}")->assertOk();

        $this->assertSame('[redacted]', WebhookRequest::sole()->headers['authorization']);
    }

    public function test_it_stores_binary_bodies_as_base64(): void
    {
        $endpoint = Endpoint::create();
        $binary = "\xff\xfe\x00\x01";

        $this->call('POST', "/api/hooks/{$endpoint->id}", content: $binary)->assertOk();

        $stored = WebhookRequest::sole();
        $this->assertSame('base64', $stored->body_encoding);
        $this->assertSame($binary, base64_decode($stored->body));
        $this->assertSame(4, $stored->size);
    }

    public function test_it_rejects_bodies_over_the_limit(): void
    {
        config(['webhooks.max_body_bytes' => 10]);
        $endpoint = Endpoint::create();

        $this->call('POST', "/api/hooks/{$endpoint->id}", content: str_repeat('a', 11))->assertStatus(413);

        $this->assertDatabaseCount('webhook_requests', 0);
    }

    public function test_an_unknown_endpoint_returns_404(): void
    {
        $this->postJson('/api/hooks/'.str()->uuid())->assertNotFound();
    }
}
