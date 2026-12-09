<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::query()->pluck('id', 'slug');

        $products = [
            [
                'category' => 'smartphones',
                'name' => 'Aurora X5 Smartphone',
                'description' => 'A bright 6.7" display, all-day battery and a camera system that makes every shot look effortless.',
                'price' => 74999,
                'stock' => 18,
                'featured' => true,
                'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'smartphones',
                'name' => 'Pulse Mini Phone',
                'description' => 'A compact phone with a big personality. Fast charging, clean software and a pocket-friendly size.',
                'price' => 32999,
                'stock' => 24,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'laptops',
                'name' => 'Nimbus Air 14 Laptop',
                'description' => 'Feather-light aluminium body, a vivid display and enough battery for a full day of work.',
                'price' => 119999,
                'stock' => 12,
                'featured' => true,
                'image' => 'https://images.unsplash.com/photo-1496181133206-80ce9b88a853?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'laptops',
                'name' => 'Quantum Pro 16',
                'description' => 'A creator laptop with a colour-accurate screen and serious performance for heavy workloads.',
                'price' => 184999,
                'stock' => 6,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'audio',
                'name' => 'Echo Studio Headphones',
                'description' => 'Wireless over-ear headphones with deep bass, soft ear cushions and 40 hours of playback.',
                'price' => 18999,
                'stock' => 30,
                'featured' => true,
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'audio',
                'name' => 'Boom Wireless Speaker',
                'description' => 'A room-filling Bluetooth speaker in a rugged, water-resistant shell for indoor and outdoor listening.',
                'price' => 8499,
                'stock' => 40,
                'featured' => true,
                'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'cameras',
                'name' => 'Lumina Mirrorless Camera',
                'description' => 'A travel-ready mirrorless camera with fast autofocus, 4K video and a compact prime lens.',
                'price' => 154999,
                'stock' => 4,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'men',
                'name' => 'Heritage Denim Jacket',
                'description' => 'A timeless mid-wash denim jacket with a relaxed fit and sturdy metal buttons.',
                'price' => 7999,
                'stock' => 22,
                'featured' => true,
                'sizes' => ['S' => 6, 'M' => 8, 'L' => 5, 'XL' => 3],
                'image' => 'https://images.unsplash.com/photo-1543076447-215ad9ba6923?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'men',
                'name' => 'Everyday Cotton Tee',
                'description' => 'Soft combed cotton with a clean cut that layers easily under jackets and overshirts.',
                'price' => 1999,
                'stock' => 80,
                'featured' => false,
                'sizes' => ['S' => 20, 'M' => 24, 'L' => 20, 'XL' => 16],
                'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'women',
                'name' => 'Sienna Wrap Dress',
                'description' => 'A flattering wrap silhouette in a breathable fabric, finished with a soft tie waist.',
                'price' => 6499,
                'stock' => 16,
                'featured' => true,
                'sizes' => ['XS' => 4, 'S' => 5, 'M' => 4, 'L' => 3],
                'image' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'women',
                'name' => 'Luna Leather Handbag',
                'description' => 'A structured everyday bag with a roomy interior, gold-tone hardware and an adjustable strap.',
                'price' => 8999,
                'stock' => 14,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1584917865442-de89df76afd3?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'footwear',
                'name' => 'Trail Runner Sneakers',
                'description' => 'Lightweight runners with a cushioned sole and breathable knit upper for daily miles.',
                'price' => 9999,
                'stock' => 28,
                'featured' => true,
                'sizes' => ['39' => 6, '40' => 8, '41' => 7, '42' => 5, '43' => 2],
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'footwear',
                'name' => 'Classic Leather Loafers',
                'description' => 'Hand-finished leather loafers that pair equally well with denim and tailored trousers.',
                'price' => 7499,
                'stock' => 19,
                'featured' => false,
                'sizes' => ['39' => 4, '40' => 5, '41' => 5, '42' => 3, '43' => 2],
                'image' => 'https://images.unsplash.com/photo-1614252369475-531eba835eb1?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'furniture',
                'name' => 'Oakline Lounge Chair',
                'description' => 'A solid oak frame with a deep, supportive seat — the quiet hero of a reading corner.',
                'price' => 24999,
                'stock' => 7,
                'featured' => true,
                'image' => 'https://images.unsplash.com/photo-1567538096630-e0c55bd6374c?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'furniture',
                'name' => 'Halo Floor Lamp',
                'description' => 'A slim floor lamp with a warm linen shade and a dimmable LED bulb included.',
                'price' => 8999,
                'stock' => 21,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1507473885765-e6ed057f782c?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'kitchen',
                'name' => 'BrewMaster Coffee Maker',
                'description' => 'A compact pour-over style brewer with precise temperature control and a thermal carafe.',
                'price' => 12999,
                'stock' => 15,
                'featured' => true,
                'image' => 'https://images.unsplash.com/photo-1517668808822-9ebb02f2a0e6?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'kitchen',
                'name' => 'Aero Blender Pro',
                'description' => 'A powerful countertop blender for smoothies, sauces and soups, with dishwasher-safe parts.',
                'price' => 6999,
                'stock' => 25,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1570222094114-d054a817e56b?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'skincare',
                'name' => 'Glow Ritual Serum',
                'description' => 'A lightweight vitamin C serum that brightens, smooths and layers beautifully under moisturiser.',
                'price' => 3499,
                'stock' => 45,
                'featured' => true,
                'image' => 'https://images.unsplash.com/photo-1556228720-195a672e8a03?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'skincare',
                'name' => 'Hydra Day Cream',
                'description' => 'Daily hydration with ceramides and hyaluronic acid for a soft, comfortable finish.',
                'price' => 2899,
                'stock' => 38,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1570194065650-d99fb4bedf0a?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'fragrance',
                'name' => 'Amber Noir Perfume',
                'description' => 'Warm amber, cedar and a hint of vanilla — an evening scent with impressive longevity.',
                'price' => 11999,
                'stock' => 20,
                'featured' => true,
                'image' => 'https://images.unsplash.com/photo-1541643600914-78b084683601?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'fitness',
                'name' => 'FlexGrip Yoga Mat',
                'description' => 'A non-slip, extra-cushioned mat with alignment guides and a carry strap.',
                'price' => 2999,
                'stock' => 50,
                'featured' => false,
                'image' => 'https://images.unsplash.com/photo-1601925260368-ae2f83cf8b7f?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'fitness',
                'name' => 'IronCore Dumbbell Set',
                'description' => 'Adjustable dumbbells with a compact stand — a full home gym in a small footprint.',
                'price' => 15999,
                'stock' => 9,
                'featured' => true,
                'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=900&q=80',
            ],
            [
                'category' => 'outdoors',
                'name' => 'Summit Trek Backpack',
                'description' => 'A weather-resistant 35L pack with a ventilated back panel, hip belt and laptop sleeve.',
                'price' => 8499,
                'stock' => 17,
                'featured' => true,
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?auto=format&fit=crop&w=900&q=80',
            ],
        ];

        foreach ($products as $data) {
            $categorySlug = $data['category'];

            $product = Product::updateOrCreate(
                ['name' => $data['name']],
                [
                    'category_id' => $categories[$categorySlug] ?? null,
                    'description' => $data['description'],
                    'price' => $data['price'],
                    'image' => $data['image'],
                    'stock' => $data['stock'],
                    'is_featured' => $data['featured'],
                    'is_active' => true,
                ],
            );

            if (! empty($data['sizes'])) {
                $sizeIds = [];

                foreach ($data['sizes'] as $name => $stock) {
                    $size = $product->sizes()->updateOrCreate(
                        ['name' => (string) $name],
                        ['stock' => $stock, 'sort_order' => count($sizeIds)],
                    );

                    $sizeIds[] = $size->getKey();
                }

                $product->sizes()->whereNotIn('id', $sizeIds)->delete();
                $product->update(['stock' => (int) array_sum($data['sizes'])]);
            }
        }
    }
}
