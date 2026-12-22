<?php

namespace Tests\Feature;

use App\Models\Endpoint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EndpointTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_an_endpoint_with_a_unique_url(): void
    {
        $response = $this->postJson('/api/endpoints', ['name' => 'Payments'])->assertCreated();

        $id = $response->json('data.id');
        $this->assertTrue(str()->isUuid($id, 4));
        $response->assertJsonPath('data.name', 'Payments')
            ->assertJsonPath('data.url', url("/api/hooks/{$id}"));
    }

    public function test_it_rejects_a_name_that_is_too_long(): void
    {
        $this->postJson('/api/endpoints', ['name' => str_repeat('a', 101)])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('name');
    }

    public function test_deleting_an_endpoint_also_deletes_its_requests(): void
    {
        $endpoint = Endpoint::create();
        $this->postJson("/api/hooks/{$endpoint->id}", ['ping' => 'ok'])->assertOk();

        $this->deleteJson("/api/endpoints/{$endpoint->id}")->assertNoContent();

        $this->assertDatabaseCount('endpoints', 0);
        $this->assertDatabaseCount('webhook_requests', 0);
    }
}
