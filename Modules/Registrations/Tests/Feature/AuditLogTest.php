<?php

namespace Modules\Registrations\Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Events\Models\Event;
use Modules\Registrations\Models\Registration;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_status_change_is_written_to_the_polymorphic_audit_log(): void
    {
        $user = User::factory()->create();
        $event = Event::factory()->create();
        $this->actingAs($user)->post(route('registrations.store', $event->id));
        $registration = Registration::first();

        $this->actingAs($user)->delete(route('registrations.destroy', $registration));

        $this->assertDatabaseHas('audit_logs', [
            'auditable_type' => 'registration',
            'auditable_id' => $registration->id,
            'action' => 'registration_status_changed',
            'user_id' => $user->id,
        ]);
        $this->assertSame(['status' => 'cancelled'], $registration->auditLogs()->latest('id')->first()->new_values);
    }
}
