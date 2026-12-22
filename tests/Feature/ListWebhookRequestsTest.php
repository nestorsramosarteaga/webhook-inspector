<?php

namespace Tests\Feature;

use App\Models\Endpoint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListWebhookRequestsTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_lists_the_newest_requests_first(): void
    {
        $endpoint = Endpoint::create();
        $this->postJson("/api/hooks/{$endpoint->id}/first");
        $this->postJson("/api/hooks/{$endpoint->id}/second");

        $this->getJson("/api/endpoints/{$endpoint->id}/requests")
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.path', 'second')
            ->assertJsonPath('meta.total', 2);
    }

    public function test_it_only_shows_requests_of_the_given_endpoint(): void
    {
        $endpoint = Endpoint::create();
        $other = Endpoint::create();
        $this->postJson("/api/hooks/{$other->id}");

        $this->getJson("/api/endpoints/{$endpoint->id}/requests")->assertOk()->assertJsonCount(0, 'data');
    }

    public function test_it_filters_by_method(): void
    {
        $endpoint = Endpoint::create();
        $this->postJson("/api/hooks/{$endpoint->id}");
        $this->putJson("/api/hooks/{$endpoint->id}");

        $this->getJson("/api/endpoints/{$endpoint->id}/requests?method=PUT")
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.method', 'PUT');
    }

    public function test_it_rejects_an_invalid_method_filter(): void
    {
        $endpoint = Endpoint::create();

        $this->getJson("/api/endpoints/{$endpoint->id}/requests?method=NOPE")->assertUnprocessable();
    }
}
