<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\DeliveryCity;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\StoreSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_shows_categories_and_only_featured_products(): void
    {
        $category = Category::factory()->create(['name' => 'Gadgets']);

        Product::factory()->create([
            'name' => 'Featured Widget',
            'category_id' => $category->id,
            'is_featured' => true,
            'is_active' => true,
        ]);

        Product::factory()->create([
            'name' => 'Hidden Widget',
            'category_id' => $category->id,
            'is_featured' => false,
            'is_active' => false,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Gadgets')
            ->assertSee('Featured Widget')
            ->assertDontSee('Hidden Widget');
    }

    public function test_shop_page_filters_products_by_parent_category_including_subcategories(): void
    {
        $parent = Category::factory()->create(['name' => 'Electronics', 'slug' => 'electronics']);
        $child = Category::factory()->subcategoryOf($parent)->create(['name' => 'Headphones']);

        $other = Category::factory()->create(['name' => 'Fashion']);

        Product::factory()->create([
            'name' => 'Studio Headphones',
            'category_id' => $child->id,
            'is_active' => true,
        ]);

        Product::factory()->create([
            'name' => 'Denim Jacket',
            'category_id' => $other->id,
            'is_active' => true,
        ]);

        $this->get(route('shop.index', ['category' => $parent->slug]))
            ->assertOk()
            ->assertSee('Studio Headphones')
            ->assertDontSee('Denim Jacket');
    }

    public function test_shop_page_sorts_products_by_price_from_low_to_high(): void
    {
        Product::factory()->create(['name' => 'Alpha Budget Item', 'price' => 100, 'is_active' => true]);
        Product::factory()->create(['name' => 'Bravo Mid Item', 'price' => 200, 'is_active' => true]);
        Product::factory()->create(['name' => 'Charlie Premium Item', 'price' => 300, 'is_active' => true]);

        $this->get(route('shop.index', ['sort' => 'price_low']))
            ->assertOk()
            ->assertSeeInOrder(['Alpha Budget Item', 'Bravo Mid Item', 'Charlie Premium Item']);
    }

    public function test_shop_page_sorts_products_by_price_from_high_to_low(): void
    {
        Product::factory()->create(['name' => 'Alpha Budget Item', 'price' => 100, 'is_active' => true]);
        Product::factory()->create(['name' => 'Bravo Mid Item', 'price' => 200, 'is_active' => true]);
        Product::factory()->create(['name' => 'Charlie Premium Item', 'price' => 300, 'is_active' => true]);

        $this->get(route('shop.index', ['sort' => 'price_high']))
            ->assertOk()
            ->assertSeeInOrder(['Charlie Premium Item', 'Bravo Mid Item', 'Alpha Budget Item']);
    }

    public function test_product_page_shows_add_to_cart_for_available_products(): void
    {
        $product = Product::factory()->create([
            'name' => 'Everyday Backpack',
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->get(route('shop.show', $product))
            ->assertOk()
            ->assertSee('Everyday Backpack')
            ->assertSee('Add to cart')
            ->assertSee('In stock');
    }

    public function test_guests_can_add_products_to_the_cart(): void
    {
        $product = Product::factory()->create([
            'name' => 'Canvas Tote',
            'price' => 1500,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->post(route('cart.add', $product), ['quantity' => 2])
            ->assertRedirect();

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Canvas Tote')
            ->assertSee('Rs. 3,000.00')
            ->assertSee('Log in to checkout')
            ->assertDontSee('Proceed to checkout');
    }

    public function test_checkout_requires_authentication(): void
    {
        $this->get(route('checkout.index'))->assertRedirect(route('login'));
    }

    public function test_authenticated_customer_can_place_an_order(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create([
            'name' => 'Desk Lamp',
            'price' => 3000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 2]);

        $response = $this->actingAs($user)->post(route('checkout.store'), [
            'customer_name' => $user->name,
            'email' => $user->email,
            'phone' => '9800000000',
            'address' => '12 Market Street',
            'city' => 'Lalitpur',
            'payment_method' => 'cod',
        ]);

        $order = Order::first();

        $this->assertNotNull($order);

        $response->assertRedirect(route('orders.show', $order));

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'subtotal' => 6000,
            'shipping' => 0,
            'total' => 6000,
            'status' => Order::STATUS_PENDING,
        ]);

        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_name' => 'Desk Lamp',
            'quantity' => 2,
        ]);

        $this->assertSame(3, $product->fresh()->stock);

        $this->actingAs($user)
            ->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_number)
            ->assertSee('Desk Lamp');
    }

    public function test_admin_can_manage_city_delivery_fees(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('admin.delivery-cities.store'), [
                'name' => 'Kathmandu',
                'delivery_cost' => 150,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.delivery-cities.index'));

        $city = DeliveryCity::where('name', 'Kathmandu')->firstOrFail();

        $this->assertSame('150.00', $city->delivery_cost);
        $this->assertTrue($city->is_active);

        $this->actingAs($admin)
            ->put(route('admin.delivery-cities.update', $city), [
                'name' => 'Kathmandu Valley',
                'delivery_cost' => 175,
                'is_active' => 0,
            ])
            ->assertRedirect(route('admin.delivery-cities.index'));

        $this->assertDatabaseHas('delivery_cities', [
            'id' => $city->id,
            'name' => 'Kathmandu Valley',
            'delivery_cost' => 175,
            'is_active' => 0,
        ]);
    }

    public function test_checkout_applies_the_delivery_fee_for_the_selected_city(): void
    {
        $user = User::factory()->create();

        DeliveryCity::create([
            'name' => 'Kathmandu',
            'delivery_cost' => 150,
            'is_active' => true,
        ]);

        $product = Product::factory()->create([
            'name' => 'City Delivery Item',
            'price' => 1000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 1]);

        $this->actingAs($user)
            ->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Kathmandu')
            ->assertSee('Rs. 150.00');

        $this->actingAs($user)
            ->post(route('checkout.store'), array_merge(
                $this->checkoutPayload($user),
                ['city' => 'Kathmandu'],
            ))
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'city' => 'Kathmandu',
            'subtotal' => 1000,
            'shipping' => 150,
            'total' => 1150,
        ]);
    }

    public function test_admin_can_change_the_free_delivery_amount(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->patch(route('admin.delivery-settings.update'), [
                'free_delivery_threshold' => 1500,
            ])
            ->assertRedirect(route('admin.delivery-cities.index'));

        $this->assertDatabaseHas('store_settings', [
            'free_delivery_threshold' => 1500,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Free delivery on orders over Rs. 1,500');
    }

    public function test_reaching_the_free_delivery_amount_removes_the_city_delivery_fee(): void
    {
        StoreSetting::query()->firstOrFail()->update([
            'free_delivery_threshold' => 1000,
        ]);

        $user = User::factory()->create();

        DeliveryCity::create([
            'name' => 'Kathmandu',
            'delivery_cost' => 150,
            'is_active' => true,
        ]);

        $product = Product::factory()->create([
            'name' => 'Free Delivery Item',
            'price' => 600,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 2]);

        $this->actingAs($user)
            ->post(route('checkout.store'), array_merge(
                $this->checkoutPayload($user),
                ['city' => 'Kathmandu'],
            ))
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'user_id' => $user->id,
            'subtotal' => 1200,
            'shipping' => 0,
            'total' => 1200,
        ]);
    }

    public function test_checkout_requires_a_configured_city_when_delivery_cities_exist(): void
    {
        $user = User::factory()->create();

        DeliveryCity::create([
            'name' => 'Kathmandu',
            'delivery_cost' => 150,
            'is_active' => true,
        ]);

        $product = Product::factory()->create([
            'name' => 'Required City Item',
            'price' => 1000,
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->actingAs($user)->post(route('cart.add', $product), ['quantity' => 1]);

        $payload = $this->checkoutPayload($user);
        unset($payload['city']);

        $this->actingAs($user)
            ->post(route('checkout.store'), $payload)
            ->assertSessionHasErrors('city');

        $this->assertDatabaseCount('orders', 0);
    }

    public function test_customers_cannot_view_another_customers_order(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $order = Order::create([
            'user_id' => $owner->id,
            'order_number' => 'ORD-TEST-0001',
            'customer_name' => $owner->name,
            'email' => $owner->email,
            'phone' => '9800000000',
            'address' => 'Somewhere',
            'payment_method' => 'cod',
            'subtotal' => 1000,
            'shipping' => 200,
            'total' => 1200,
            'status' => Order::STATUS_PENDING,
        ]);

        $this->actingAs($other)
            ->get(route('orders.show', $order))
            ->assertForbidden();
    }

    public function test_product_with_sizes_requires_a_size_selection(): void
    {
        $product = Product::factory()->create([
            'name' => 'Linen Shirt',
            'stock' => 10,
            'is_active' => true,
        ]);

        $size = ProductSize::create([
            'product_id' => $product->id,
            'name' => 'M',
            'stock' => 4,
        ]);

        $this->post(route('cart.add', $product), ['quantity' => 1])
            ->assertSessionHas('error');

        $this->assertNull(session('cart.items'));

        $this->post(route('cart.add', $product), [
            'quantity' => 2,
            'size_id' => $size->id,
        ])->assertSessionHas('success');

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Linen Shirt')
            ->assertSee('Size:')
            ->assertSee('M');
    }

    public function test_buy_now_adds_the_item_and_redirects_to_checkout(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create([
            'name' => 'Weekend Duffle',
            'price' => 2500,
            'stock' => 3,
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('cart.add', $product), [
                'quantity' => 1,
                'buy_now' => 1,
            ])
            ->assertRedirect(route('checkout.index'));

        $this->actingAs($user)
            ->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Weekend Duffle');
    }

    public function test_last_item_cannot_be_sold_twice_when_two_customers_checkout(): void
    {
        $firstCustomer = User::factory()->create();
        $secondCustomer = User::factory()->create();

        $product = Product::factory()->create([
            'name' => 'Last Pair Sneakers',
            'price' => 4000,
            'stock' => 1,
            'is_active' => true,
        ]);

        $size = ProductSize::create([
            'product_id' => $product->id,
            'name' => '42',
            'stock' => 1,
        ]);

        $this->actingAs($firstCustomer)
            ->post(route('cart.add', $product), [
                'quantity' => 1,
                'size_id' => $size->id,
            ])
            ->assertSessionHas('success');

        $this->actingAs($firstCustomer)
            ->post(route('checkout.store'), $this->checkoutPayload($firstCustomer))
            ->assertRedirect();

        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(0, $product->fresh()->stock);
        $this->assertSame(0, $size->fresh()->stock);

        $this->actingAs($secondCustomer)
            ->withSession([
                'cart.items' => [
                    $product->id.':'.$size->id => [
                        'product_id' => $product->id,
                        'size_id' => $size->id,
                        'quantity' => 1,
                    ],
                ],
            ])
            ->post(route('checkout.store'), $this->checkoutPayload($secondCustomer))
            ->assertSessionHasErrors('cart');

        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(0, $product->fresh()->stock);
        $this->assertSame(0, $size->fresh()->stock);
    }

    public function test_reviews_are_only_allowed_after_a_delivered_order(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create([
            'name' => 'Reviewable Jacket',
            'stock' => 5,
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-REVIEW-0001',
            'customer_name' => $user->name,
            'email' => $user->email,
            'phone' => '9800000000',
            'address' => 'Somewhere',
            'payment_method' => 'cod',
            'subtotal' => 1000,
            'shipping' => 200,
            'total' => 1200,
            'status' => Order::STATUS_SHIPPED,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 1000,
            'quantity' => 1,
            'line_total' => 1000,
        ]);

        $this->actingAs($user)
            ->post(route('reviews.store', $product), [
                'rating' => 5,
                'comment' => 'Excellent quality and fast delivery.',
            ])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('reviews', 0);

        $order->update(['status' => Order::STATUS_COMPLETED]);

        $this->actingAs($user)
            ->post(route('reviews.store', $product), [
                'rating' => 5,
                'title' => 'Love it',
                'comment' => 'Excellent quality and fast delivery.',
            ])
            ->assertRedirect(route('shop.show', $product));

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'order_id' => $order->id,
            'rating' => 5,
        ]);

        $this->actingAs($user)
            ->get(route('shop.show', $product))
            ->assertOk()
            ->assertSee('Customer reviews')
            ->assertSee('Excellent quality and fast delivery.');
    }

    public function test_admin_can_add_sizes_with_per_size_stock(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)
            ->post(route('products.store'), [
                'name' => 'Sized Product',
                'description' => 'A product with sizes',
                'price' => 1500,
                'sizes_present' => 1,
                'sizes' => [
                    ['name' => 'S', 'stock' => 3],
                    ['name' => 'M', 'stock' => 2],
                ],
            ])
            ->assertRedirect(route('products.index'));

        $product = Product::where('name', 'Sized Product')->firstOrFail();

        $this->assertSame(5, $product->stock);
        $this->assertDatabaseHas('product_sizes', ['product_id' => $product->id, 'name' => 'S', 'stock' => 3]);
        $this->assertDatabaseHas('product_sizes', ['product_id' => $product->id, 'name' => 'M', 'stock' => 2]);
    }

    public function test_low_stock_and_size_options_are_shown_on_the_product_page(): void
    {
        $product = Product::factory()->create([
            'name' => 'Low Stock Tee',
            'stock' => 14,
            'is_active' => true,
        ]);

        ProductSize::create([
            'product_id' => $product->id,
            'name' => 'L',
            'stock' => 14,
        ]);

        $this->get(route('shop.show', $product))
            ->assertOk()
            ->assertSee('Low stock — only 14 left')
            ->assertSee('Choose a size')
            ->assertSee('Buy now');
    }

    private function checkoutPayload(User $user): array
    {
        return [
            'customer_name' => $user->name,
            'email' => $user->email,
            'phone' => '9800000000',
            'address' => '12 Market Street',
            'city' => 'Lalitpur',
            'payment_method' => 'cod',
        ];
    }
}
