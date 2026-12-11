<?php

namespace Tests\Feature;

use App\Models\HeroSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminHeroTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.hero.edit'))->assertRedirect(route('login'));
    }

    public function test_regular_users_cannot_manage_the_hero(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user)
            ->get(route('admin.hero.edit'))
            ->assertForbidden();

        $this->actingAs($user)
            ->patch(route('admin.hero.update'), $this->heroPayload())
            ->assertForbidden();
    }

    public function test_admin_can_view_the_hero_editor(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.hero.edit'))
            ->assertOk()
            ->assertSee('Homepage hero')
            ->assertSee('New arrivals just landed')
            ->assertSee('Shop the latest.')
            ->assertSee('Save hero');
    }

    public function test_homepage_uses_the_local_default_hero_image(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('/images/hero-shopping.jpg')
            ->assertDontSee('unsplash.com');
    }

    public function test_admin_can_update_the_hero_content(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->patch(route('admin.hero.update'), $this->heroPayload([
                'hero_badge' => 'Fresh drop',
                'hero_title' => 'New season.',
                'hero_title_accent' => 'Made for you.',
                'hero_description' => 'A brand new collection has arrived.',
                'hero_primary_label' => 'Browse the collection',
                'hero_primary_url' => '/shop',
                'hero_secondary_label' => 'Join the store',
                'hero_secondary_auth_label' => 'View dashboard',
                'hero_trust_1' => 'Fast shipping',
                'hero_trust_2' => 'Easy exchanges',
            ]))
            ->assertRedirect(route('admin.hero.edit'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('hero_settings', [
            'title' => 'New season.',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Fresh drop')
            ->assertSee('New season.')
            ->assertSee('Made for you.')
            ->assertSee('A brand new collection has arrived.')
            ->assertSee('Browse the collection')
            ->assertSee('Fast shipping')
            ->assertSee('Easy exchanges');
    }

    public function test_admin_can_upload_a_hero_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->patch(route('admin.hero.update'), $this->heroPayload([
                'hero_image' => UploadedFile::fake()->image('hero.jpg', 1600, 900),
            ]))
            ->assertRedirect(route('admin.hero.edit'))
            ->assertSessionHasNoErrors();

        $path = HeroSetting::query()->value('image');

        $this->assertNotNull($path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_admin_can_remove_a_custom_hero_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->patch(route('admin.hero.update'), $this->heroPayload([
            'hero_image' => UploadedFile::fake()->image('hero.jpg', 1600, 900),
        ]));

        $path = HeroSetting::query()->value('image');

        $this->assertNotNull($path);

        $this->actingAs($admin)
            ->patch(route('admin.hero.update'), $this->heroPayload([
                'remove_hero_image' => 1,
            ]))
            ->assertRedirect(route('admin.hero.edit'))
            ->assertSessionHasNoErrors();

        $this->assertNull(HeroSetting::query()->value('image'));
        Storage::disk('public')->assertMissing($path);
    }

    public function test_admin_must_upload_a_valid_image(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->patch(route('admin.hero.update'), $this->heroPayload([
                'hero_image' => UploadedFile::fake()->create('hero.txt', 10, 'text/plain'),
            ]))
            ->assertSessionHasErrors('hero_image');
    }

    public function test_admin_cannot_save_an_unsafe_button_link(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->patch(route('admin.hero.update'), $this->heroPayload([
                'hero_primary_url' => 'javascript:alert(1)',
            ]))
            ->assertSessionHasErrors('hero_primary_url');
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function heroPayload(array $overrides = []): array
    {
        return array_merge([
            'hero_badge' => 'New arrivals just landed',
            'hero_title' => 'Shop the latest.',
            'hero_title_accent' => 'Love what you find.',
            'hero_description' => 'Discover quality products.',
            'hero_primary_label' => 'Shop Now',
            'hero_primary_url' => '/shop',
            'hero_secondary_label' => 'Create an account',
            'hero_secondary_auth_label' => 'Go to Dashboard',
            'hero_trust_1' => 'Secure checkout',
            'hero_trust_2' => 'Easy returns',
        ], $overrides);
    }
}
