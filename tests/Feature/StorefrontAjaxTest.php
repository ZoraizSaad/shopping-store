<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StorefrontAjaxTest extends TestCase
{
    use RefreshDatabase;

    public function test_adding_to_cart_with_ajax_returns_cart_count_and_message(): void
    {
        $product = Product::factory()->create([
            'name' => 'Ajax Kettle',
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->postJson(route('cart.add', $product), ['quantity' => 2])
            ->assertOk()
            ->assertJsonPath('cartCount', 2)
            ->assertJsonPath('redirect', null)
            ->assertJsonPath('message', 'Ajax Kettle was added to your cart.');

        $this->getJson(route('cart.mini'))
            ->assertOk()
            ->assertJsonPath('count', 2);
    }

    public function test_buy_now_with_ajax_returns_checkout_redirect(): void
    {
        $product = Product::factory()->create([
            'name' => 'Ajax Mug',
            'stock' => 5,
            'is_active' => true,
        ]);

        $this->postJson(route('cart.add', $product), ['buy_now' => 1])
            ->assertOk()
            ->assertJsonPath('cartCount', 1)
            ->assertJsonPath('redirect', route('checkout.index'))
            ->assertJsonPath('message', 'Ajax Mug is ready for checkout.');
    }

    public function test_cart_update_and_remove_return_rendered_cart_html(): void
    {
        $product = Product::factory()->create([
            'name' => 'Ajax Lamp',
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->postJson(route('cart.add', $product), ['quantity' => 1])->assertOk();

        $response = $this->patchJson(route('cart.update', $product), ['quantity' => 3])
            ->assertOk()
            ->assertJsonPath('cartCount', 3);

        $this->assertStringContainsString('Ajax Lamp', $response->json('html'));
        $this->assertStringContainsString('Rs. ', $response->json('html'));

        $response = $this->deleteJson(route('cart.remove', $product))
            ->assertOk()
            ->assertJsonPath('cartCount', 0);

        $this->assertStringContainsString('Your cart is empty', $response->json('html'));
    }

    public function test_clearing_the_cart_returns_the_empty_state(): void
    {
        $first = Product::factory()->create(['name' => 'Ajax Plate', 'stock' => 10, 'is_active' => true]);
        $second = Product::factory()->create(['name' => 'Ajax Bowl', 'stock' => 10, 'is_active' => true]);

        $this->postJson(route('cart.add', $first), ['quantity' => 1])->assertOk();
        $this->postJson(route('cart.add', $second), ['quantity' => 2])->assertOk();

        $response = $this->deleteJson(route('cart.clear'))
            ->assertOk()
            ->assertJsonPath('cartCount', 0)
            ->assertJsonPath('subtotal', 0);

        $this->assertStringContainsString('Your cart is empty', $response->json('html'));
    }

    public function test_mini_cart_returns_html_and_item_count(): void
    {
        $product = Product::factory()->create([
            'name' => 'Ajax Tray',
            'stock' => 10,
            'is_active' => true,
        ]);

        $this->postJson(route('cart.add', $product), ['quantity' => 2])->assertOk();

        $response = $this->getJson(route('cart.mini'))
            ->assertOk()
            ->assertJsonPath('count', 2);

        $this->assertStringContainsString('Ajax Tray', $response->json('html'));
        $this->assertStringContainsString('Qty 2', $response->json('html'));
    }

    public function test_empty_mini_cart_returns_empty_state(): void
    {
        $response = $this->getJson(route('cart.mini'))
            ->assertOk()
            ->assertJsonPath('count', 0);

        $this->assertStringContainsString('Your cart is empty', $response->json('html'));
    }

    public function test_navbar_search_suggestions_return_matching_products_and_categories(): void
    {
        $category = Category::factory()->create(['name' => 'Dumbbells', 'slug' => 'dumbbells']);

        $product = Product::factory()->create([
            'name' => 'Adjustable Dumbbell',
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        Product::factory()->create([
            'name' => 'Dumbbell Rack',
            'is_active' => false,
        ]);

        $response = $this->getJson(route('shop.suggest', ['q' => 'Dumbbell']))
            ->assertOk()
            ->assertJsonCount(1, 'products')
            ->assertJsonCount(1, 'categories')
            ->assertJsonPath('products.0.name', 'Adjustable Dumbbell')
            ->assertJsonPath('products.0.url', route('shop.show', $product))
            ->assertJsonPath('categories.0.name', 'Dumbbells')
            ->assertJsonPath('categories.0.url', route('shop.index', ['category' => 'dumbbells']));

        $this->assertNotNull($response->json('products.0.price'));
    }

    public function test_navbar_search_suggestions_need_at_least_two_characters(): void
    {
        Product::factory()->create(['name' => 'Dumbbell', 'is_active' => true]);

        $this->getJson(route('shop.suggest', ['q' => 'D']))
            ->assertOk()
            ->assertJsonCount(0, 'products')
            ->assertJsonCount(0, 'categories');
    }

    public function test_submitting_a_review_with_ajax_returns_updated_partials(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create([
            'name' => 'Ajax Review Jacket',
            'stock' => 5,
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-AJAX-REVIEW-1',
            'customer_name' => $user->name,
            'email' => $user->email,
            'phone' => '9800000000',
            'address' => 'Somewhere',
            'payment_method' => 'cod',
            'subtotal' => 1000,
            'shipping' => 200,
            'total' => 1200,
            'status' => Order::STATUS_COMPLETED,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 1000,
            'quantity' => 1,
            'line_total' => 1000,
        ]);

        $response = $this->actingAs($user)
            ->postJson(route('reviews.store', $product), [
                'rating' => 5,
                'title' => 'Great jacket',
                'comment' => 'Excellent quality and fast delivery.',
            ])
            ->assertOk()
            ->assertJsonPath('message', 'Thank you for your review!');

        $this->assertNotNull($response->json('reviewId'));

        $this->assertStringContainsString('Excellent quality and fast delivery.', $response->json('reviews'));
        $this->assertStringContainsString('data-review-id="'.$response->json('reviewId').'"', $response->json('reviews'));
        $this->assertStringContainsString('Thanks for your review!', $response->json('panel'));
        $this->assertStringContainsString('1 review', $response->json('ratingBadge'));

        $this->assertDatabaseHas('reviews', [
            'product_id' => $product->id,
            'user_id' => $user->id,
            'order_id' => $order->id,
            'rating' => 5,
            'title' => 'Great jacket',
        ]);
    }

    public function test_submitting_a_review_before_delivery_returns_json_error(): void
    {
        $user = User::factory()->create();

        $product = Product::factory()->create([
            'name' => 'Ajax Review Lamp',
            'stock' => 5,
            'is_active' => true,
        ]);

        $order = Order::create([
            'user_id' => $user->id,
            'order_number' => 'ORD-AJAX-REVIEW-2',
            'customer_name' => $user->name,
            'email' => $user->email,
            'phone' => '9800000001',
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
            ->postJson(route('reviews.store', $product), [
                'rating' => 4,
                'comment' => 'Waiting for delivery to finish.',
            ])
            ->assertStatus(422)
            ->assertJsonPath(
                'message',
                'You can review this product after an order containing it has been delivered.',
            );

        $this->assertDatabaseCount('reviews', 0);
    }
}
