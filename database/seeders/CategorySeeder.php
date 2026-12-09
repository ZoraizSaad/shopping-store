<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $tree = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Phones, laptops, audio gear and cameras for everyday life.',
                'image' => 'https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=1200&q=80',
                'sort_order' => 1,
                'children' => [
                    ['name' => 'Smartphones', 'slug' => 'smartphones', 'sort_order' => 1],
                    ['name' => 'Laptops', 'slug' => 'laptops', 'sort_order' => 2],
                    ['name' => 'Audio', 'slug' => 'audio', 'sort_order' => 3],
                    ['name' => 'Cameras', 'slug' => 'cameras', 'sort_order' => 4],
                ],
            ],
            [
                'name' => 'Fashion',
                'slug' => 'fashion',
                'description' => 'Wardrobe essentials, footwear and accessories that feel good.',
                'image' => 'https://images.unsplash.com/photo-1445205170230-053b83016050?auto=format&fit=crop&w=1200&q=80',
                'sort_order' => 2,
                'children' => [
                    ['name' => 'Men', 'slug' => 'men', 'sort_order' => 1],
                    ['name' => 'Women', 'slug' => 'women', 'sort_order' => 2],
                    ['name' => 'Footwear', 'slug' => 'footwear', 'sort_order' => 3],
                ],
            ],
            [
                'name' => 'Home & Living',
                'slug' => 'home-living',
                'description' => 'Thoughtful pieces for a calmer, warmer home.',
                'image' => 'https://images.unsplash.com/photo-1484101403633-562f891dc89a?auto=format&fit=crop&w=1200&q=80',
                'sort_order' => 3,
                'children' => [
                    ['name' => 'Furniture', 'slug' => 'furniture', 'sort_order' => 1],
                    ['name' => 'Kitchen', 'slug' => 'kitchen', 'sort_order' => 2],
                ],
            ],
            [
                'name' => 'Beauty',
                'slug' => 'beauty',
                'description' => 'Skincare and fragrance with a clean, modern feel.',
                'image' => 'https://images.unsplash.com/photo-1596462502278-27bfdc403348?auto=format&fit=crop&w=1200&q=80',
                'sort_order' => 4,
                'children' => [
                    ['name' => 'Skincare', 'slug' => 'skincare', 'sort_order' => 1],
                    ['name' => 'Fragrance', 'slug' => 'fragrance', 'sort_order' => 2],
                ],
            ],
            [
                'name' => 'Sports & Outdoors',
                'slug' => 'sports-outdoors',
                'description' => 'Gear that helps you move more and explore further.',
                'image' => 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?auto=format&fit=crop&w=1200&q=80',
                'sort_order' => 5,
                'children' => [
                    ['name' => 'Fitness', 'slug' => 'fitness', 'sort_order' => 1],
                    ['name' => 'Outdoors', 'slug' => 'outdoors', 'sort_order' => 2],
                ],
            ],
        ];

        foreach ($tree as $parentData) {
            $children = $parentData['children'];
            unset($parentData['children']);

            $parent = Category::updateOrCreate(
                ['slug' => $parentData['slug']],
                $parentData + ['parent_id' => null, 'is_active' => true],
            );

            foreach ($children as $childData) {
                Category::updateOrCreate(
                    ['slug' => $childData['slug']],
                    $childData + [
                        'parent_id' => $parent->id,
                        'is_active' => true,
                        'description' => null,
                        'image' => null,
                    ],
                );
            }
        }
    }
}
