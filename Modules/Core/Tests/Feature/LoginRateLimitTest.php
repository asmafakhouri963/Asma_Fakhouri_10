<?php

namespace Modules\Core\Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginRateLimitTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_sixth_login_attempt_in_a_minute_is_throttled(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => 'x@lamma.test', 'password' => 'wrong'])->assertStatus(302);
        }

        $this->post('/login', ['email' => 'x@lamma.test', 'password' => 'wrong'])->assertStatus(429);
    }
}
