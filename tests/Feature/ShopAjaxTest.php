<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopAjaxTest extends TestCase
{
    use RefreshDatabase;

    public function test_shop_listing_returns_json_partials_for_ajax_requests(): void
    {
        $category = Category::factory()->create(['name' => 'Electronics', 'slug' => 'electronics']);

        Product::factory()->create([
            'name' => 'Studio Headphones',
            'category_id' => $category->id,
            'is_active' => true,
        ]);

        Product::factory()->create([
            'name' => 'Denim Jacket',
            'category_id' => Category::factory()->create(['name' => 'Fashion', 'slug' => 'fashion'])->id,
            'is_active' => true,
        ]);

        $response = $this->getJson(route('shop.index', ['category' => $category->slug]));

        $response->assertOk()
            ->assertJsonStructure(['header', 'filters', 'results', 'url']);

        $data = $response->json();

        $this->assertStringContainsString('Studio Headphones', $data['results']);
        $this->assertStringNotContainsString('Denim Jacket', $data['results']);
        $this->assertStringContainsString('Electronics', $data['header']);
        $this->assertStringContainsString('electronics', $data['filters']);
        $this->assertSame(route('shop.index', ['category' => $category->slug]), $data['url']);
    }

    public function test_shop_listing_json_partials_include_pagination_links(): void
    {
        Product::factory()->count(15)->create(['is_active' => true]);

        $data = $this->getJson(route('shop.index'))->assertOk()->json();

        $this->assertStringContainsString('page=2', $data['results']);
    }

    public function test_shop_listing_still_renders_full_html_for_regular_requests(): void
    {
        Product::factory()->create([
            'name' => 'Everyday Backpack',
            'is_active' => true,
        ]);

        $this->get(route('shop.index'))
            ->assertOk()
            ->assertSee('shop-app', false)
            ->assertSee('Everyday Backpack');
    }
}
