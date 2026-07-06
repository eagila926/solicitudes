<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_can_be_rendered(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
    }

    public function test_permission_form_stays_public(): void
    {
        $response = $this->get(route('permisos.create'));

        $response->assertOk();
    }

    public function test_internal_user_can_login_with_role(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('secret-password'),
            'role' => 'Admin',
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'admin@example.com',
            'password' => 'secret-password',
        ]);

        $response->assertRedirect(route('panel'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_panel_requires_authentication(): void
    {
        $response = $this->get(route('panel'));

        $response->assertRedirect(route('login'));
    }
}
