<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('profile.show'))->assertRedirect(route('login'));
    }

    public function test_profile_page_greets_the_authenticated_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Zoraiz Saad',
            'role' => User::ROLE_USER,
        ]);

        $this->actingAs($user)
            ->get(route('profile.show'))
            ->assertOk()
            ->assertSee('Hi, Zoraiz Saad')
            ->assertSee($user->email);
    }

    public function test_profile_link_is_only_visible_to_regular_users(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Profile');

        $this->actingAs($admin)
            ->get(route('products.index'))
            ->assertOk()
            ->assertDontSee('Profile');
    }

    public function test_profile_edit_page_can_be_rendered(): void
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'role' => User::ROLE_USER,
        ]);

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Edit Profile')
            ->assertSee('Old Name');
    }

    public function test_user_can_update_their_profile(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => 'Updated Name',
                'email' => 'updated@example.com',
                'phone' => '03001234567',
                'address' => 'Updated Address',
            ])
            ->assertRedirect(route('profile.show'));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'phone' => '03001234567',
            'address' => 'Updated Address',
            'role' => User::ROLE_USER,
        ]);
    }

    public function test_email_must_be_unique_when_updating_profile(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        User::factory()->create(['email' => 'taken@example.com']);

        $this->actingAs($user)
            ->patch(route('profile.update'), [
                'name' => $user->name,
                'email' => 'taken@example.com',
                'phone' => '03001234567',
                'address' => 'Some Address',
            ])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'email' => $user->email,
        ]);
    }

    public function test_guests_cannot_edit_profiles(): void
    {
        $this->get(route('profile.edit'))->assertRedirect(route('login'));

        $this->patch(route('profile.update'), [])->assertRedirect(route('login'));
    }
}
