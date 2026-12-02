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
        $customer = User::where('email', 'cliente@demo.com')->first();
        $products = Product::inRandomOrder()->take(6)->get();

        if (! $customer || $products->isEmpty()) {
            return;
        }

        $demos = [
            [
                'number' => 'ORD-DEMO-0001',
                'status' => 'delivered',
                'days_ago' => 14,
                'items' => [[0, 1], [1, 2]],
            ],
            [
                'number' => 'ORD-DEMO-0002',
                'status' => 'shipped',
                'days_ago' => 5,
                'items' => [[2, 1], [3, 1]],
            ],
            [
                'number' => 'ORD-DEMO-0003',
                'status' => 'pending',
                'days_ago' => 1,
                'items' => [[4, 2]],
            ],
        ];

        foreach ($demos as $demo) {
            $order = Order::updateOrCreate(
                ['order_number' => $demo['number']],
                [
                    'user_id' => $customer->id,
                    'customer_name' => $customer->name,
                    'customer_email' => $customer->email,
                    'customer_phone' => $customer->phone ?? '+51 988 777 666',
                    'shipping_address' => 'Av. Bella Vista 456, Dpto. 302',
                    'shipping_city' => 'Lima',
                    'shipping_reference' => 'Frente al parque',
                    'subtotal' => 0,
                    'shipping_cost' => 0,
                    'discount' => 0,
                    'total' => 0,
                    'payment_method' => 'demo',
                    'status' => $demo['status'],
                ]
            );

            $order->items()->delete();
            $order->histories()->delete();

            $subtotal = 0.0;

            foreach ($demo['items'] as [$index, $quantity]) {
                $product = $products[$index % $products->count()];
                $lineTotal = $product->effective_price * $quantity;
                $subtotal += $lineTotal;

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'unit_price' => $product->effective_price,
                    'quantity' => $quantity,
                    'line_total' => $lineTotal,
                ]);
            }

            $order->update([
                'subtotal' => $subtotal,
                'shipping_cost' => 0,
                'total' => $subtotal,
            ]);

            $statuses = match ($demo['status']) {
                'delivered' => ['pending', 'paid', 'preparing', 'shipped', 'delivered'],
                'shipped' => ['pending', 'paid', 'preparing', 'shipped'],
                'paid' => ['pending', 'paid'],
                default => ['pending'],
            };

            foreach ($statuses as $offset => $status) {
                $order->histories()->forceCreate([
                    'status' => $status,
                    'note' => match ($status) {
                        'pending' => 'Pedido creado. Pago pendiente de confirmación.',
                        'paid' => 'Pago simulado confirmado por el cliente.',
                        'preparing' => 'Pedido en preparación por el equipo de la tienda.',
                        'shipped' => 'Pedido enviado con el courier.',
                        'delivered' => 'Pedido entregado con éxito.',
                        default => null,
                    },
                    'changed_by' => $customer->id,
                    'created_at' => now()->subDays($demo['days_ago'])->addHours($offset * 8),
                    'updated_at' => now()->subDays($demo['days_ago'])->addHours($offset * 8),
                ]);
            }

            $createdAt = now()->subDays($demo['days_ago']);

            $order->forceFill([
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
                'paid_at' => in_array($demo['status'], ['paid', 'preparing', 'shipped', 'delivered'], true) ? $createdAt->copy()->addHours(1) : null,
                'shipped_at' => in_array($demo['status'], ['shipped', 'delivered'], true) ? $createdAt->copy()->addDays(2) : null,
                'delivered_at' => $demo['status'] === 'delivered' ? $createdAt->copy()->addDays(6) : null,
            ])->save();
        }
    }
}
