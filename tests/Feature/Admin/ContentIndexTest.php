<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentIndexTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_open_posts_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_admin' => true]);

        $this->actingAs($admin)->get('/admin/posts')->assertOk();
    }

    public function test_admin_can_open_pages_index(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'is_admin' => true]);

        $this->actingAs($admin)->get('/admin/pages')->assertOk();
    }
}
