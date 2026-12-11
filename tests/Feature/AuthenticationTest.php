<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_library_pages_require_a_librarian_sign_in(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->get(route('books.index'))->assertRedirect(route('login'));
        $this->get(route('members.index'))->assertRedirect(route('login'));
        $this->get(route('loans.index'))->assertRedirect(route('login'));
    }

    public function test_guest_can_register_and_is_signed_in(): void
    {
        $this->get(route('register'))->assertOk()->assertSee('Create an account');

        $this->post(route('register.store'), [
            'name' => 'Taylor Reed',
            'email' => 'taylor@example.test',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'StrongPass123!',
        ])->assertRedirect(route('dashboard'));

        $user = User::where('email', 'taylor@example.test')->firstOrFail();

        $this->assertAuthenticatedAs($user);
        $this->assertTrue(Hash::check('StrongPass123!', $user->password));
        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Taylor Reed',
            'email' => 'taylor@example.test',
        ]);
    }

    public function test_registration_rejects_duplicate_emails_and_mismatched_passwords(): void
    {
        User::factory()->create(['email' => 'taken@example.test']);

        $this->from(route('register'))->post(route('register.store'), [
            'name' => 'New Reader',
            'email' => 'taken@example.test',
            'password' => 'StrongPass123!',
            'password_confirmation' => 'DifferentPass123!',
        ])->assertRedirect(route('register'))->assertSessionHasErrors(['email', 'password']);

        $this->assertDatabaseCount('users', 1);
        $this->assertGuest();
    }

    public function test_librarian_can_sign_in_and_sign_out(): void
    {
        $user = User::factory()->create(['password' => 'secret-password']);

        $this->post(route('login.store'), ['email' => $user->email, 'password' => 'secret-password'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_invalid_librarian_credentials_are_rejected(): void
    {
        User::factory()->create(['email' => 'librarian@example.test', 'password' => 'secret-password']);

        $this->from(route('login'))->post(route('login.store'), [
            'email' => 'librarian@example.test',
            'password' => 'incorrect',
        ])->assertRedirect(route('login'))->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}