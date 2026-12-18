<?php

namespace Modules\Registrations\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Modules\Events\Models\Event;
use Modules\Registrations\Models\Registration;
use Tests\TestCase;

class RegistrationsApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_registering_through_the_api_returns_201(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $event = Event::factory()->create();

        $this->postJson("/api/v1/events/{$event->id}/registrations")
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status.value', 'confirmed');
    }

    public function test_the_api_requires_a_token(): void
    {
        $event = Event::factory()->create();

        $this->postJson("/api/v1/events/{$event->id}/registrations")->assertUnauthorized();
    }

    public function test_business_errors_are_returned_as_422_json(): void
    {
        Sanctum::actingAs(User::factory()->create());
        $event = Event::factory()->membersOnly()->create();

        $this->postJson("/api/v1/events/{$event->id}/registrations")
            ->assertUnprocessable()
            ->assertJsonPath('success', false);
    }

    public function test_cancelling_through_the_api(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        $registration = Registration::factory()->create(['user_id' => $user->id]);

        $this->deleteJson("/api/v1/registrations/{$registration->id}")
            ->assertOk()
            ->assertJsonPath('data.status.value', 'cancelled');
    }

    public function test_my_registrations_are_paginated_with_event_data(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);
        Registration::factory()->count(2)->create(['user_id' => $user->id]);

        $this->getJson('/api/v1/me/registrations')
            ->assertOk()
            ->assertJsonPath('meta.total', 2)
            ->assertJsonStructure(['data' => [['id', 'status', 'event' => ['title', 'starts_at']]]]);
    }
}
