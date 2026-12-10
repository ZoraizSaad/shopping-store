<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProductsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('products.index'))->assertRedirect(route('login'));
    }

    public function test_create_form_renders(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->get(route('products.create'))
            ->assertOk()
            ->assertSee('Add Product')
            ->assertSee('Product Name');
    }

    public function test_products_page_lists_products(): void
    {
        $user = User::factory()->create();
        Product::factory()->create(['name' => 'Test Product']);

        $this->actingAs($user)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Test Product');
    }

    public function test_product_can_be_created(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('products.store'), [
                'name' => 'New Product',
                'description' => 'A new product',
                'price' => 99.99,
            ])
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['name' => 'New Product']);
    }

    public function test_product_can_be_updated(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $product = Product::factory()->create(['name' => 'Old Name']);

        $this->actingAs($admin)
            ->put(route('products.update', $product), [
                'name' => 'Updated Name',
                'description' => $product->description,
                'price' => 50,
            ])
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_product_can_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $product = Product::factory()->create();

        $this->actingAs($admin)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    public function test_regular_users_cannot_manage_products(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        $product = Product::factory()->create(['name' => 'Locked Product']);

        $this->actingAs($user)
            ->get(route('products.create'))
            ->assertForbidden();

        $this->actingAs($user)
            ->get(route('products.edit', $product))
            ->assertForbidden();

        $this->actingAs($user)
            ->post(route('products.store'), [
                'name' => 'Not Allowed',
                'description' => 'Should not be created',
                'price' => 10,
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->put(route('products.update', $product), [
                'name' => 'Not Allowed',
                'description' => $product->description,
                'price' => 10,
            ])
            ->assertForbidden();

        $this->actingAs($user)
            ->delete(route('products.destroy', $product))
            ->assertForbidden();

        $this->assertDatabaseHas('products', [
            'id' => $product->id,
            'name' => 'Locked Product',
        ]);
    }

    public function test_dashboard_shows_products_summary(): void
    {
        $user = User::factory()->create();
        Product::factory()->create(['name' => 'Dashboard Product']);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Dashboard Product');
    }

    public function test_regular_users_see_the_shop_grid_without_admin_actions(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        Product::factory()->create();

        $this->actingAs($user)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Shop Products')
            ->assertSee('Browse our latest products')
            ->assertSee('Rs.')
            ->assertDontSee('Add to Cart')
            ->assertDontSee('Delete');
    }

    public function test_admins_keep_product_management_actions(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        Product::factory()->create();

        $this->actingAs($admin)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Edit')
            ->assertSee('Delete')
            ->assertDontSee('Add to Cart');
    }

    public function test_flash_messages_render_on_the_products_page(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);
        Product::factory()->create();

        $this->actingAs($user)
            ->withSession([
                'success' => 'Products updated.',
                'error' => 'Something went wrong.',
            ])
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Products updated.')
            ->assertSee('Something went wrong.');
    }
}
