<?php

namespace Database\Seeders;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ContactMessage;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommerceDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@northline.test'],
            [
                'name' => 'Northline Admin',
                'password' => 'password',
                'is_admin' => true,
                'email_verified_at' => now(),
            ]
        );

        $customer = User::query()->updateOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Jordan Reed',
                'password' => 'password',
                'is_admin' => false,
                'email_verified_at' => now(),
            ]
        );

        $products = Product::query()->orderBy('id')->take(4)->get();
        if ($products->isEmpty()) {
            return;
        }

        $activeCart = Cart::query()->updateOrCreate(
            ['user_id' => $customer->id, 'status' => 'active'],
            ['email' => $customer->email, 'session_id' => 'demo-session-active']
        );

        $activeCart->items()->delete();
        foreach ($products->take(2) as $product) {
            CartItem::query()->create([
                'cart_id' => $activeCart->id,
                'product_id' => $product->id,
                'quantity' => 1,
                'unit_price' => $product->price,
            ]);
        }

        $abandonedCart = Cart::query()->updateOrCreate(
            ['session_id' => 'demo-session-abandoned'],
            [
                'user_id' => null,
                'email' => 'guest@example.com',
                'status' => 'abandoned',
            ]
        );

        $abandonedCart->items()->delete();
        CartItem::query()->create([
            'cart_id' => $abandonedCart->id,
            'product_id' => $products->first()->id,
            'quantity' => 2,
            'unit_price' => $products->first()->price,
        ]);

        $orderProducts = $products->take(3);
        $subtotal = $orderProducts->sum(fn (Product $p) => (float) $p->price);
        $discount = round($subtotal * 0.10, 2);

        $order = Order::query()->updateOrCreate(
            ['order_number' => 'AP-DEMO0001'],
            [
                'user_id' => $customer->id,
                'cart_id' => null,
                'email' => $customer->email,
                'customer_name' => $customer->name,
                'phone' => '+44 7700 900123',
                'status' => 'paid',
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'total' => $subtotal - $discount,
                'discount_code' => 'FIRST10',
                'shipping_address' => "Jordan Reed\n12 Research Way\nLondon\nSW1A 1AA\nUnited Kingdom",
                'notes' => 'Demo order for Filament admin.',
            ]
        );

        $order->items()->delete();
        foreach ($orderProducts as $product) {
            OrderItem::query()->create([
                'order_id' => $order->id,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_slug' => $product->slug,
                'quantity' => 1,
                'unit_price' => $product->price,
                'line_total' => $product->price,
            ]);
        }

        ContactMessage::query()->updateOrCreate(
            ['email' => 'hello@example.com', 'subject' => 'Order question'],
            [
                'name' => 'Alex Chen',
                'message' => 'Interested in wholesale pricing for cellular repair compounds. Research use only.',
                'status' => 'new',
            ]
        );

        // Ensure admin flag stuck even if user existed from filament:make-user
        $admin->forceFill(['is_admin' => true])->save();
    }
}
