<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Seeder;

class ReviewSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            [
                'order_number' => 'ORD-SEED-0001',
                'name' => 'Aarav Sharma',
                'email' => 'aarav@shop.test',
                'phone' => '+977 9811111111',
                'address' => 'Baneshwor, Kathmandu',
                'product' => 'Echo Studio Headphones',
                'rating' => 5,
                'title' => 'Fantastic sound and comfort',
                'comment' => 'The bass is deep without drowning out vocals, and I can wear these for hours. Delivery was quick too.',
            ],
            [
                'order_number' => 'ORD-SEED-0002',
                'name' => 'Maya Rai',
                'email' => 'maya@shop.test',
                'phone' => '+977 9822222222',
                'address' => 'Patan, Lalitpur',
                'product' => 'Sienna Wrap Dress',
                'rating' => 4,
                'title' => 'Lovely fit',
                'comment' => 'The fabric is light and the wrap sits nicely. I ordered the medium and it fits true to size.',
            ],
            [
                'order_number' => 'ORD-SEED-0003',
                'name' => 'Nirajan Karki',
                'email' => 'nirajan@shop.test',
                'phone' => '+977 9833333333',
                'address' => 'Lakeside, Pokhara',
                'product' => 'Trail Runner Sneakers',
                'rating' => 5,
                'title' => 'Comfortable from day one',
                'comment' => 'No break-in needed. I use them for morning runs and walking around town, and they still look great.',
            ],
            [
                'order_number' => 'ORD-SEED-0004',
                'name' => 'Sofia Gurung',
                'email' => 'sofia@shop.test',
                'phone' => '+977 9844444444',
                'address' => 'Dharan, Sunsari',
                'product' => 'Heritage Denim Jacket',
                'rating' => 5,
                'title' => 'Great quality denim',
                'comment' => 'The material feels substantial and the fit is relaxed without being boxy. Exactly what I wanted.',
            ],
        ];

        foreach ($samples as $sample) {
            $product = Product::query()->where('name', $sample['product'])->first();

            if (! $product) {
                continue;
            }

            $customer = User::updateOrCreate(
                ['email' => $sample['email']],
                [
                    'name' => $sample['name'],
                    'password' => 'password',
                    'role' => User::ROLE_USER,
                    'phone' => $sample['phone'],
                    'address' => $sample['address'],
                ],
            );

            $subtotal = (float) $product->price;
            $shipping = $subtotal >= 5000 ? 0 : 200;

            $order = Order::updateOrCreate(
                ['order_number' => $sample['order_number']],
                [
                    'user_id' => $customer->id,
                    'customer_name' => $customer->name,
                    'email' => $customer->email,
                    'phone' => $customer->phone,
                    'address' => $customer->address,
                    'city' => null,
                    'payment_method' => 'cod',
                    'subtotal' => $subtotal,
                    'shipping' => $shipping,
                    'total' => $subtotal + $shipping,
                    'status' => Order::STATUS_COMPLETED,
                ],
            );

            $order->items()->delete();

            $size = $product->sizes->first();

            $order->items()->create([
                'product_id' => $product->id,
                'size_id' => $size?->id,
                'product_name' => $product->name,
                'size' => $size?->name,
                'product_image' => $product->image,
                'price' => $product->price,
                'quantity' => 1,
                'line_total' => $product->price,
            ]);

            Review::updateOrCreate(
                [
                    'product_id' => $product->id,
                    'user_id' => $customer->id,
                ],
                [
                    'order_id' => $order->id,
                    'rating' => $sample['rating'],
                    'title' => $sample['title'],
                    'comment' => $sample['comment'],
                ],
            );
        }
    }
}
