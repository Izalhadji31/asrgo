<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_users_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
            'terms' => true,
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_password_must_be_at_least_eight_characters(): void
    {
        $response = $this->from('/register')->post('/register', [
            'name' => 'Test Pendek',
            'email' => 'pendek@example.com',
            'password' => '1234567',
            'password_confirmation' => '1234567',
            'terms' => true,
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'pendek@example.com']);
    }

    public function test_registration_page_only_for_customers_without_role_options(): void
    {
        $response = $this->get('/register');

        $response->assertOk();
        $response->assertDontSee('Daftar sebagai');
        $response->assertDontSee('Informasi Role');
        $response->assertSee('Daftar Akun');
        $response->assertDontSee('Masuk untuk mengakses dashboard Anda');
    }

    public function test_self_registration_always_creates_customer_even_if_role_is_sent(): void
    {
        $response = $this->post('/register', [
            'name' => 'Calon Mitra',
            'email' => 'calonmitra@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'mitra',
            'terms' => true,
        ]);

        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('users', [
            'email' => 'calonmitra@example.com',
            'role' => 'customer',
        ]);
        $this->assertDatabaseMissing('users', [
            'email' => 'calonmitra@example.com',
            'role' => 'mitra',
        ]);
    }

    public function test_registration_accepts_uppercase_email_and_stores_it_lowercased(): void
    {
        $response = $this->post('/register', [
            'name' => 'Email Kapital',
            'email' => 'Kapital.User@Example.COM',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'terms' => true,
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('dashboard', absolute: false));
        $this->assertDatabaseHas('users', [
            'email' => 'kapital.user@example.com',
            'role' => 'customer',
        ]);
    }
}
