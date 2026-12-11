<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class LegacyDebugRoutesTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_debug_routes_are_not_registered(): void
    {
        foreach (['admin.quick-login', 'admin.emergency-reset-admin', 'debug.auth', 'debug.layout', 'test.layout'] as $name) {
            $this->assertFalse(Route::has($name), "Unsafe legacy route registered: {$name}");
        }
    }

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        User::factory()->create(['email' => 'admin@school.local', 'role' => 'admin', 'is_admin' => true]);
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_non_admin_cannot_access_admin_dashboard(): void
    {
        $user = User::factory()->create(['role' => 'editor', 'is_admin' => false]);
        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
    }
}
