<?php

namespace Modules\Core\Tests\Feature;

use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Laravel disables CSRF verification while running tests, so these tests
 * bind a version of the middleware that does not skip it.
 */
class CsrfProtectionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->app->bind(PreventRequestForgery::class, fn ($app) => new class($app, $app['encrypter']) extends PreventRequestForgery
        {
            protected function runningUnitTests(): bool
            {
                return false;
            }
        });
    }

    public function test_a_form_post_without_csrf_token_returns_419(): void
    {
        $this->post('/login', ['email' => 'a@b.test', 'password' => 'secret123'])
            ->assertStatus(419);
    }

    public function test_a_form_post_with_a_valid_token_passes_the_csrf_check(): void
    {
        $this->withSession(['_token' => 'test-token'])
            ->post('/login', ['_token' => 'test-token', 'email' => 'a@b.test', 'password' => 'secret123'])
            ->assertStatus(302); // reaches validation / auth, not 419
    }
}
