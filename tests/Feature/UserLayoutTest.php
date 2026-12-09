<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_shows_navbar_hero_and_footer(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Shop the latest.')
            ->assertSee('Shop Now')
            ->assertSee('All rights reserved')
            ->assertSee('Log in')
            ->assertSee('Create an account');
    }

    public function test_regular_users_get_top_navigation_without_the_admin_sidebar(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Home')
            ->assertSee('Dashboard')
            ->assertSee('Log out')
            ->assertSee('All rights reserved')
            ->assertDontSee('User Management');
    }

    public function test_admins_keep_the_sidebar_navigation(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('User Management')
            ->assertDontSee('All rights reserved');
    }
}
