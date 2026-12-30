<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use PHPUnit\Framework\Attributes\TestWith;
use Tests\TestCase;

class SpaAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    #[TestWith(['GET', '/api/v1/tickets'])]
    #[TestWith(['POST', '/api/v1/tickets'])]
    #[TestWith(['GET', '/api/v1/tickets/1'])]
    #[TestWith(['PUT', '/api/v1/tickets/1'])]
    #[TestWith(['PATCH', '/api/v1/tickets/1'])]
    #[TestWith(['DELETE', '/api/v1/tickets/1'])]
    public function test_ticket_routes_return_401_for_guests(string $method, string $path): void
    {
        $this->json($method, $path)->assertUnauthorized();
    }

    public function test_registration_stores_preferences_and_starts_a_client_session(): void
    {
        $this->postJson('/api/v1/register', [
            'first_name' => 'Ana', 'last_name' => 'Silva', 'email' => 'ANA@example.org',
            'department' => 'Financeiro', 'password' => 'Segura123!', 'password_confirmation' => 'Segura123!',
            'terms' => true, 'email_updates' => true, 'role' => 'admin',
        ])->assertCreated()->assertExactJson(['name' => 'Ana Silva']);

        $user = User::where('email', 'ana@example.org')->sole();
        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('Segura123!', $user->password));
        $this->assertTrue($user->isCliente());
        $this->assertSame('Financeiro', $user->department);
        $this->assertNotNull($user->terms_accepted_at);
        $this->assertTrue((bool) $user->email_updates);
    }

    public function test_invalid_registration_returns_field_errors_without_creating_an_account(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/v1/register', [
            'email' => strtoupper($user->email), 'password' => 'weak', 'password_confirmation' => 'different',
            'department' => 'invalid', 'terms' => false,
        ])->assertUnprocessable()->assertJsonValidationErrors(['first_name', 'last_name', 'email', 'password', 'department', 'terms']);

        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_registration_rejects_passwords_exceeding_the_bcrypt_byte_limit(): void
    {
        $password = str_repeat('á', 36).'A1!';
        $this->postJson('/api/v1/register', [
            'password' => $password, 'password_confirmation' => $password,
        ])->assertUnprocessable()->assertJsonValidationErrors('password');
        $this->assertGuest();
    }

    public function test_users_can_sign_in_remember_the_session_and_log_out(): void
    {
        $user = User::factory()->create();

        $this->postJson('/api/v1/login', [
            'email' => $user->email, 'password' => 'password', 'remember' => true,
        ])->assertOk()->assertJsonPath('name', $user->name)->assertCookie(Auth::guard()->getRecallerName());

        $this->assertAuthenticatedAs($user);
        $this->postJson('/api/v1/logout')->assertNoContent();
        $this->assertGuest();
    }

    public function test_invalid_credentials_return_an_error_and_account_requires_a_session(): void
    {
        $this->postJson('/api/v1/login', [
            'email' => 'missing@example.org', 'password' => 'invalid',
        ])->assertUnprocessable()->assertJsonValidationErrors('email');
        $this->assertGuest();
        $this->get('/conta')->assertRedirectToRoute('login');
    }
}
