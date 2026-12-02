<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StoreSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_public_store_pages_load(): void
    {
        $product = Product::firstOrFail();

        $this->get('/')->assertOk()->assertSee('Chinita Store');
        $this->get('/productos')->assertOk()->assertSee($product->name);
        $this->get('/productos/'.$product->slug)->assertOk()->assertSee($product->name);
        $this->get('/carrito')->assertOk();
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
    }

    public function test_customer_can_buy_and_pay(): void
    {
        $customer = User::where('email', 'cliente@demo.com')->firstOrFail();
        $product = Product::where('stock', '>', 0)->firstOrFail();

        $this->actingAs($customer)->get('/mi-cuenta')->assertOk();

        $this->actingAs($customer)
            ->post(route('cart.add', $product), ['quantity' => 2])
            ->assertRedirect();

        $this->actingAs($customer)->get('/carrito')->assertOk()->assertSee($product->name);
        $this->actingAs($customer)->get('/checkout')->assertOk();

        $response = $this->actingAs($customer)->post('/checkout', [
            'customer_name' => 'Cliente Demo',
            'customer_email' => 'cliente@demo.com',
            'customer_phone' => '+51 988 777 666',
            'shipping_address' => 'Av. Siempre Viva 123',
            'shipping_city' => 'Lima',
            'shipping_reference' => 'Frente al parque',
            'save_address' => 1,
        ]);

        $order = Order::latest()->firstOrFail();

        $response->assertRedirect(route('checkout.success', $order));
        $this->assertSame('pending', $order->status);
        $this->assertSame(2, $order->items()->sum('quantity'));

        $this->actingAs($customer)
            ->post(route('checkout.pay-demo', $order))
            ->assertRedirect(route('checkout.success', $order));

        $this->assertSame('paid', $order->fresh()->status);

        $this->actingAs($customer)->get(route('account.orders.show', $order))->assertOk();
    }

    public function test_admin_pages_load(): void
    {
        $admin = User::where('email', 'admin@chinitastore.com')->firstOrFail();
        $customer = User::where('email', 'cliente@demo.com')->firstOrFail();
        $product = Product::firstOrFail();

        $order = Order::create([
            'order_number' => Order::generateNumber(),
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'customer_phone' => '+51 988 777 666',
            'shipping_address' => 'Av. Siempre Viva 123',
            'shipping_city' => 'Lima',
            'subtotal' => $product->price,
            'shipping_cost' => 0,
            'discount' => 0,
            'total' => $product->price,
            'payment_method' => 'demo',
            'status' => 'pending',
        ]);

        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));

        $this->actingAs($admin)->get('/admin')->assertOk()->assertSee('Dashboard');
        $this->actingAs($admin)->get('/admin/productos')->assertOk()->assertSee($product->name);
        $this->actingAs($admin)->get('/admin/productos/create')->assertOk();
        $this->actingAs($admin)->get('/admin/productos/'.$product->slug.'/edit')->assertOk();
        $this->actingAs($admin)->get('/admin/categorias')->assertOk();
        $this->actingAs($admin)->get('/admin/categorias/create')->assertOk();
        $this->actingAs($admin)->get('/admin/pedidos')->assertOk();
        $this->actingAs($admin)->get('/admin/pedidos/'.$order->id)->assertOk();
        $this->actingAs($admin)->get('/admin/clientes')->assertOk();
        $this->actingAs($admin)->get('/admin/clientes/'.$customer->id)->assertOk();
        $this->actingAs($admin)->get('/admin/apariencia')->assertOk();
        $this->actingAs($admin)->get('/admin/banners')->assertOk();
        $this->actingAs($admin)->get('/admin/banners/create')->assertOk();
        $this->actingAs($admin)->get('/admin/medios')->assertOk();
    }

    public function test_new_registration_receives_customer_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Nueva Clienta',
            'email' => 'nueva@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));

        $user = User::where('email', 'nueva@example.com')->firstOrFail();

        $this->assertTrue($user->hasRole('cliente'));
        $this->assertFalse($user->isAdmin());
    }

    public function test_customer_cannot_access_admin(): void
    {
        $customer = User::where('email', 'cliente@demo.com')->firstOrFail();

        $this->actingAs($customer)->get('/admin')->assertForbidden();
    }
}
