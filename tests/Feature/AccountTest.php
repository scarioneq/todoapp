<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class AccountTest extends TestCase
{
    use RefreshDatabase;

    public function test_analytics_page_renders_for_new_account(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/analytics')->assertOk();
    }

    public function test_someday_page_removed(): void
    {
        $this->actingAs(User::factory()->create());

        $this->get('/someday')->assertNotFound();
    }

    public function test_unverified_user_has_five_project_limit(): void
    {
        $user = User::factory()->unverified()->create();
        $this->actingAs($user);

        Project::factory()->count(5)->create(['user_id' => $user->id]);

        $this->post('/projects', ['name' => 'Шестой проект'])->assertSessionHasErrors('projects');
        $this->assertDatabaseCount('projects', 5);
    }

    public function test_verified_user_can_create_up_to_twenty_projects(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        Project::factory()->count(19)->create(['user_id' => $user->id]);

        $this->post('/projects', ['name' => 'Двадцатый проект'])->assertSessionHasNoErrors();
        $this->assertDatabaseCount('projects', 20);

        $this->post('/projects', ['name' => 'Лишний проект'])->assertSessionHasErrors('projects');
        $this->assertDatabaseCount('projects', 20);
    }

    public function test_registration_sends_verification_email(): void
    {
        Notification::fake();

        $this->post('/register', [
            'name' => 'Новый пользователь',
            'email' => 'newbie@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $user = User::where('email', 'newbie@example.com')->first();
        $this->assertNotNull($user);
        $this->assertNull($user->email_verified_at);

        Notification::assertSentTimes(VerifyEmail::class, 1);
    }
}
