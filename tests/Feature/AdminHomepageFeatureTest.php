<?php

namespace Tests\Feature;

use App\Models\HomepageFeature;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminHomepageFeatureTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.features.edit'))->assertRedirect(route('login'));
    }

    public function test_regular_users_cannot_manage_the_feature_cards(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user)
            ->get(route('admin.features.edit'))
            ->assertForbidden();

        $this->actingAs($user)
            ->patch(route('admin.features.update'), $this->featurePayload())
            ->assertForbidden();
    }

    public function test_admin_can_view_the_feature_card_editor(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('admin.features.edit'))
            ->assertOk()
            ->assertSee('Homepage feature cards')
            ->assertSee('Fast delivery')
            ->assertSee('Secure checkout')
            ->assertSee('Easy returns')
            ->assertSee('Save feature cards');
    }

    public function test_admin_can_update_the_feature_cards(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $features = HomepageFeature::query()->orderBy('sort_order')->get();

        $payload = $this->featurePayload();
        $payload['features'][$features[0]->id] = [
            'id' => $features[0]->id,
            'icon' => 'truck',
            'title' => 'Lightning delivery',
            'description' => 'Orders arrive at your door in record time.',
        ];
        $payload['features'][$features[1]->id] = [
            'id' => $features[1]->id,
            'icon' => 'shield',
            'title' => 'Protected payments',
            'description' => 'Every checkout is encrypted and secure.',
        ];
        $payload['features'][$features[2]->id] = [
            'id' => $features[2]->id,
            'icon' => 'returns',
            'title' => 'No-hassle returns',
            'description' => 'Return any item within 30 days.',
        ];

        $this->actingAs($admin)
            ->patch(route('admin.features.update'), $payload)
            ->assertRedirect(route('admin.features.edit'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('homepage_features', [
            'title' => 'Lightning delivery',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Lightning delivery')
            ->assertSee('Orders arrive at your door in record time.')
            ->assertSee('Protected payments')
            ->assertSee('Every checkout is encrypted and secure.')
            ->assertSee('No-hassle returns')
            ->assertSee('Return any item within 30 days.');
    }

    public function test_admin_must_use_a_supported_icon(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $feature = HomepageFeature::query()->orderBy('sort_order')->firstOrFail();

        $payload = $this->featurePayload();
        $payload['features'][$feature->id]['icon'] = 'invalid-icon';

        $this->actingAs($admin)
            ->patch(route('admin.features.update'), $payload)
            ->assertSessionHasErrors('features.'.$feature->id.'.icon');
    }

    public function test_admin_must_provide_a_title_and_description(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $feature = HomepageFeature::query()->orderBy('sort_order')->firstOrFail();

        $payload = $this->featurePayload();
        $payload['features'][$feature->id]['title'] = '';
        $payload['features'][$feature->id]['description'] = '';

        $this->actingAs($admin)
            ->patch(route('admin.features.update'), $payload)
            ->assertSessionHasErrors([
                'features.'.$feature->id.'.title',
                'features.'.$feature->id.'.description',
            ]);
    }

    /**
     * @return array{features: array<int, array{id: int, icon: string, title: string, description: string}>}
     */
    private function featurePayload(): array
    {
        $features = HomepageFeature::query()
            ->orderBy('sort_order')
            ->get()
            ->mapWithKeys(fn (HomepageFeature $feature): array => [
                $feature->id => [
                    'id' => $feature->id,
                    'icon' => $feature->icon,
                    'title' => $feature->title,
                    'description' => $feature->description,
                ],
            ])
            ->all();

        return ['features' => $features];
    }
}
