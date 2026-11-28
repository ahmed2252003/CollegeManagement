<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));
    }

    public function test_admin_can_view_dashboard(): void
    {
        $admin = User::factory()->create();

        $admin->forceFill([
            'is_admin' => true,
        ])->save();

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertOk();
    }

    public function test_non_admin_cannot_access_admin_pages(): void
    {
        $user = User::factory()->create();

        $user->forceFill([
            'is_admin' => false,
        ])->save();

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertForbidden();
    }
}
