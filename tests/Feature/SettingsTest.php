<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_theme_toggle_is_persisted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson('/settings/theme', ['theme' => 'dark'])
            ->assertOk();

        $this->assertSame('dark', $user->fresh()->theme);
    }

    public function test_theme_toggle_rejects_unknown_theme(): void
    {
        $user = User::factory()->create(['theme' => 'light']);

        $this->actingAs($user)
            ->postJson('/settings/theme', ['theme' => 'neon'])
            ->assertStatus(422);

        $this->assertSame('light', $user->fresh()->theme);
    }
}
