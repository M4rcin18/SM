<?php

namespace Tests\Feature\Security;

use App\Models\Club;
use App\Models\Competition;
use App\Models\Player;
use App\Models\Season;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiSecurityTest extends TestCase
{
    use RefreshDatabase;

    // ─── Public endpoints ─────────────────────────────────────────────

    public function test_public_api_clubs_is_accessible_without_auth(): void
    {
        Club::factory()->count(3)->create();

        $response = $this->getJson('/api/v1/clubs');
        $response->assertOk();
    }

    public function test_public_api_players_is_accessible_without_auth(): void
    {
        Player::factory()->count(5)->create();

        $response = $this->getJson('/api/v1/players');
        $response->assertOk();
    }

    public function test_public_api_competitions_is_accessible_without_auth(): void
    {
        Competition::factory()->count(2)->create();

        $response = $this->getJson('/api/v1/competitions');
        $response->assertOk();
    }

    // ─── Protected endpoints ──────────────────────────────────────────

    public function test_regenerate_table_requires_sanctum_token(): void
    {
        $competition = Competition::factory()->create();
        $season      = Season::factory()->create(['competition_id' => $competition->id]);

        $response = $this->postJson("/api/v1/seasons/{$season->id}/table/regenerate");
        $response->assertUnauthorized();
    }

    public function test_invalidate_cache_requires_sanctum_token(): void
    {
        $player = Player::factory()->create();

        $response = $this->postJson("/api/v1/players/{$player->slug}/stats/invalidate");
        $response->assertUnauthorized();
    }

    public function test_create_token_requires_sanctum_auth(): void
    {
        $response = $this->postJson('/api/v1/tokens', ['token_name' => 'test']);
        $response->assertUnauthorized();
    }

    public function test_authenticated_user_can_regenerate_table(): void
    {
        $user        = User::factory()->create(['role' => 'admin']);
        $token       = $user->createToken('test-token')->plainTextToken;
        $competition = Competition::factory()->create();
        $season      = Season::factory()->create(['competition_id' => $competition->id]);

        $response = $this->withToken($token)
            ->postJson("/api/v1/seasons/{$season->id}/table/regenerate");

        $response->assertOk()
            ->assertJsonPath('message', 'Table regenerated.');
    }

    public function test_authenticated_user_can_create_token(): void
    {
        $user  = User::factory()->create(['role' => 'admin']);
        $token = $user->createToken('initial-token')->plainTextToken;

        $response = $this->withToken($token)
            ->postJson('/api/v1/tokens', ['token_name' => 'new-integration-token']);

        $response->assertStatus(201)
            ->assertJsonStructure(['token']);
    }

    public function test_revoke_all_tokens(): void
    {
        $user  = User::factory()->create(['role' => 'admin']);
        $user->createToken('token-1');
        $user->createToken('token-2');
        $token = $user->createToken('active-token')->plainTextToken;

        $this->assertCount(3, $user->tokens);

        $this->withToken($token)
            ->deleteJson('/api/v1/tokens')
            ->assertOk();

        $this->assertCount(0, $user->fresh()->tokens);
    }

    // ─── Input validation ─────────────────────────────────────────────

    public function test_api_returns_json_for_404(): void
    {
        $response = $this->getJson('/api/v1/players/nonexistent-slug');
        $response->assertNotFound()
            ->assertHeader('Content-Type', 'application/json');
    }

    public function test_api_rejects_sql_injection_in_search(): void
    {
        $response = $this->getJson('/api/v1/players?search=' . urlencode("'; DROP TABLE players; --"));
        // Should return 200 with empty results, not a 500 error
        $response->assertOk();
    }
}
