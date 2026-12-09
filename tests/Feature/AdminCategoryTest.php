<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_regular_users_cannot_manage_categories(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_USER]);

        $this->actingAs($user)
            ->get(route('admin.categories.index'))
            ->assertForbidden();
    }

    public function test_admin_can_view_categories(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $parent = Category::factory()->create(['name' => 'Electronics']);
        Category::factory()->subcategoryOf($parent)->create(['name' => 'Audio']);

        $this->actingAs($admin)
            ->get(route('admin.categories.index'))
            ->assertOk()
            ->assertSee('Electronics')
            ->assertSee('Audio')
            ->assertSee('Subcategory');
    }

    public function test_admin_can_create_a_category(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Home & Living',
                'description' => 'Things for the home',
                'sort_order' => 3,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Home & Living',
            'slug' => 'home-living',
            'parent_id' => null,
            'is_active' => true,
        ]);
    }

    public function test_admin_can_create_a_subcategory(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $parent = Category::factory()->create(['name' => 'Fashion', 'slug' => 'fashion']);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Footwear',
                'parent_id' => $parent->id,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'name' => 'Footwear',
            'slug' => 'footwear',
            'parent_id' => $parent->id,
        ]);
    }

    public function test_subcategories_cannot_be_nested_more_than_one_level(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $parent = Category::factory()->create(['name' => 'Fashion']);
        $child = Category::factory()->subcategoryOf($parent)->create(['name' => 'Shoes']);

        $this->actingAs($admin)
            ->post(route('admin.categories.store'), [
                'name' => 'Sneakers',
                'parent_id' => $child->id,
                'is_active' => 1,
            ])
            ->assertSessionHasErrors('parent_id');
    }

    public function test_admin_can_update_a_category(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::factory()->create(['name' => 'Old Name', 'slug' => 'old-name']);

        $this->actingAs($admin)
            ->put(route('admin.categories.update', $category), [
                'name' => 'New Name',
                'slug' => 'new-name',
                'sort_order' => 5,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseHas('categories', [
            'id' => $category->id,
            'name' => 'New Name',
            'slug' => 'new-name',
        ]);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::factory()->create();
        Product::factory()->create(['category_id' => $category->id]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_delete_an_empty_category(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::factory()->create();

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertRedirect(route('admin.categories.index'));

        $this->assertDatabaseMissing('categories', ['id' => $category->id]);
    }

    public function test_admin_can_view_orders_and_update_status(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create();

        $order = Order::create([
            'user_id' => $customer->id,
            'order_number' => 'ORD-TEST-1000',
            'customer_name' => $customer->name,
            'email' => $customer->email,
            'phone' => '9800000000',
            'address' => 'Somewhere',
            'payment_method' => 'cod',
            'subtotal' => 1000,
            'shipping' => 200,
            'total' => 1200,
            'status' => Order::STATUS_PENDING,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('ORD-TEST-1000');

        $this->actingAs($admin)
            ->patch(route('admin.orders.status', $order), ['status' => Order::STATUS_SHIPPED])
            ->assertRedirect(route('admin.orders.show', $order));

        $this->assertSame(Order::STATUS_SHIPPED, $order->fresh()->status);
    }
}
