<?php

namespace Tests\Feature\Security;

use App\Models\Club;
use App\Models\Competition;
use App\Models\FootballMatch;
use App\Models\Player;
use App\Models\Season;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    // ─── Unauthenticated access ───────────────────────────────────────

    public function test_unauthenticated_user_cannot_access_admin(): void
    {
        $response = $this->get(route('admin.matches.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_unauthenticated_cannot_create_match(): void
    {
        $response = $this->post(route('admin.matches.store'), []);
        $response->assertRedirect(route('login'));
    }

    // ─── Viewer role — no admin access ────────────────────────────────

    public function test_viewer_role_cannot_access_admin_panel(): void
    {
        $viewer = User::factory()->create(['role' => 'viewer']);

        $response = $this->actingAs($viewer)->get(route('admin.matches.index'));
        $response->assertForbidden();
    }

    // ─── Editor role — can read & write, but NOT delete ───────────────

    public function test_editor_can_access_admin_matches_index(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);

        $response = $this->actingAs($editor)->get(route('admin.matches.index'));
        $response->assertOk();
    }

    public function test_editor_cannot_delete_match(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $match  = $this->createMinimalMatch();

        $response = $this->actingAs($editor)
            ->delete(route('admin.matches.destroy', $match));

        $response->assertForbidden();
        $this->assertDatabaseHas('matches', ['id' => $match->id]);
    }

    public function test_editor_cannot_delete_player(): void
    {
        $editor = User::factory()->create(['role' => 'editor']);
        $player = Player::factory()->create();

        $response = $this->actingAs($editor)
            ->delete(route('admin.players.destroy', $player));

        $response->assertForbidden();
    }

    // ─── Admin role — full access ─────────────────────────────────────

    public function test_admin_can_delete_match(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $match = $this->createMinimalMatch();

        $response = $this->actingAs($admin)
            ->delete(route('admin.matches.destroy', $match));

        $response->assertRedirect(route('admin.matches.index'));
        $this->assertSoftDeleted('matches', ['id' => $match->id]);
    }

    public function test_admin_can_delete_player(): void
    {
        $admin  = User::factory()->create(['role' => 'admin']);
        $player = Player::factory()->create();

        $response = $this->actingAs($admin)
            ->delete(route('admin.players.destroy', $player));

        $response->assertRedirect(route('admin.players.index'));
        $this->assertSoftDeleted('players', ['id' => $player->id]);
    }

    // ─── Cross-match event injection ──────────────────────────────────

    public function test_event_club_must_belong_to_match(): void
    {
        $admin        = User::factory()->create(['role' => 'admin']);
        $match        = $this->createMinimalMatch();
        $foreignClub  = Club::factory()->create(); // not in the match

        $response = $this->actingAs($admin)->post(
            route('admin.matches.events.store', $match),
            [
                'club_id'    => $foreignClub->id, // Should be rejected
                'event_type' => 'goal',
                'minute'     => 30,
            ]
        );

        // The validation rule `in:homeId,awayId` should fail
        $response->assertSessionHasErrors('club_id');
    }

    // ─── Mass assignment protection ───────────────────────────────────

    public function test_player_store_ignores_non_fillable_fields(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->post(route('admin.players.store'), [
            'full_name'      => 'Test Zawodnik',
            'status_in_club' => 'active',
            'role'           => 'admin', // Should be ignored — not in $fillable
            'id'             => 99999,   // Should be ignored
        ]);

        $this->assertDatabaseMissing('players', ['id' => 99999]);
        $this->assertDatabaseHas('players', ['full_name' => 'Test Zawodnik']);
    }

    // ─── Helpers ──────────────────────────────────────────────────────

    private function createMinimalMatch(): FootballMatch
    {
        $competition = Competition::factory()->create();
        $season      = Season::factory()->create(['competition_id' => $competition->id]);
        $home        = Club::factory()->create();
        $away        = Club::factory()->create();

        return FootballMatch::factory()->create([
            'season_id'    => $season->id,
            'home_club_id' => $home->id,
            'away_club_id' => $away->id,
            'status'       => 'finished',
        ]);
    }
}
