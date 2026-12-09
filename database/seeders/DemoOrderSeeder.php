<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoOrderSeeder extends Seeder
{
    public function run(): void
    {
        $customer = User::where('email', 'demo@shop.test')->first();

        if (! $customer) {
            return;
        }

        $samples = [
            [
                'order_number' => 'ORD-DEMO-0001',
                'status' => Order::STATUS_PENDING,
                'items' => [['Echo Studio Headphones', 1], ['FlexGrip Yoga Mat', 1]],
            ],
            [
                'order_number' => 'ORD-DEMO-0002',
                'status' => Order::STATUS_SHIPPED,
                'items' => [['Heritage Denim Jacket', 1], ['Everyday Cotton Tee', 2]],
            ],
            [
                'order_number' => 'ORD-DEMO-0003',
                'status' => Order::STATUS_COMPLETED,
                'items' => [['Glow Ritual Serum', 2]],
            ],
        ];

        foreach ($samples as $sample) {
            $items = collect($sample['items'])
                ->map(function (array $line): ?array {
                    $product = Product::where('name', $line[0])->first();

                    if (! $product) {
                        return null;
                    }

                    return [
                        'product' => $product,
                        'quantity' => $line[1],
                        'line_total' => (float) $product->price * $line[1],
                    ];
                })
                ->filter()
                ->values();

            if ($items->isEmpty()) {
                continue;
            }

            $subtotal = (float) $items->sum('line_total');
            $shipping = $subtotal >= 5000 ? 0 : 200;

            $order = Order::updateOrCreate(
                ['order_number' => $sample['order_number']],
                [
                    'user_id' => $customer->id,
                    'customer_name' => $customer->name,
                    'email' => $customer->email,
                    'phone' => $customer->phone,
                    'address' => $customer->address,
                    'city' => 'Lalitpur',
                    'payment_method' => 'cod',
                    'subtotal' => $subtotal,
                    'shipping' => $shipping,
                    'total' => $subtotal + $shipping,
                    'status' => $sample['status'],
                ],
            );

            $order->items()->delete();

            foreach ($items as $item) {
                $order->items()->create([
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'product_image' => $item['product']->image,
                    'price' => $item['product']->price,
                    'quantity' => $item['quantity'],
                    'line_total' => $item['line_total'],
                ]);
            }
        }
    }
}
