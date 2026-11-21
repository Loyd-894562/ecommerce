<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Shipment;
use App\Models\User;
use Database\Seeders\DemoStoreSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EcommerceWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_complete_an_order_through_courier_delivery(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $seller = User::factory()->create(['role' => 'seller']);
        $admin = User::factory()->create(['role' => 'admin']);
        $courier = User::factory()->create(['role' => 'courier']);
        $category = Category::create(['name' => 'Electronics']);
        $product = Product::create([
            'seller_id' => $seller->id,
            'category_id' => $category->id,
            'name' => 'Demo Headphones',
            'description' => 'A test product.',
            'price' => 1250,
            'stock_quantity' => 5,
            'status' => 'active',
        ]);

        $this->actingAs($customer)
            ->get(route('products.index'))
            ->assertOk()
            ->assertSee('Demo Headphones');

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Your cart is empty');

        $this->post(route('cart.items.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ])->assertRedirect(route('cart.index'));

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Demo Headphones');

        $this->get(route('checkout.create'))
            ->assertOk()
            ->assertSee('Delivery details');

        $delivery = [
            'recipient_name' => 'Demo Customer',
            'phone' => '09170000001',
            'address_line' => '123 Example Street',
            'barangay' => 'Lahug',
            'city' => 'Cebu City',
            'province' => 'Cebu',
            'postal_code' => '6000',
            'notes' => 'Leave at the front desk.',
        ];

        $this->post(route('checkout.store'), $delivery)
            ->assertRedirect();

        $order = Order::query()->firstOrFail();
        $this->assertSame('pending_payment', $order->status);
        $this->assertSame('2500.00', $order->total_amount);
        $this->assertSame(5, $product->fresh()->stock_quantity);

        $this->get(route('payments.create', $order))
            ->assertOk()
            ->assertSee('Local demo payment');

        $this->post(route('payments.store', $order), ['method' => 'demo_declined'])
            ->assertRedirect(route('payments.create', $order))
            ->assertSessionHasErrors('payment');

        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'method' => 'demo_declined',
            'status' => 'failed',
        ]);
        $this->assertSame(5, $product->fresh()->stock_quantity);
        $this->assertDatabaseCount('cart_items', 1);

        $this->post(route('payments.store', $order), ['method' => 'demo_card'])
            ->assertRedirect(route('orders.show', $order));

        $this->assertSame('processing', $order->fresh()->status);
        $this->assertSame(3, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('payments', [
            'order_id' => $order->id,
            'method' => 'demo_card',
            'status' => 'paid',
        ]);
        $this->assertDatabaseCount('cart_items', 0);
        $this->get(route('orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_number);

        $this->actingAs($seller)
            ->post(route('orders.fulfill', $order))
            ->assertRedirect(route('orders.show', $order));

        $this->assertSame('ready_for_shipment', $order->fresh()->status);
        $shipment = Shipment::query()->where('order_id', $order->id)->firstOrFail();
        $this->assertSame('pending', $shipment->status);

        $this->actingAs($admin)
            ->put(route('manage.shipments.update', $shipment), [
                'courier_id' => $courier->id,
                'tracking_number' => 'DEMO-TRACK-001',
            ])
            ->assertRedirect(route('manage.shipments.index'));

        $shipment->refresh();
        $this->assertSame($courier->id, $shipment->courier_id);
        $this->assertSame('DEMO-TRACK-001', $shipment->tracking_number);
        $this->get(route('manage.shipments.index'))
            ->assertOk()
            ->assertSee('DEMO-TRACK-001');

        $this->actingAs($courier)
            ->get(route('courier.shipments.index'))
            ->assertOk()
            ->assertSee($order->order_number);

        $this->patch(route('courier.shipments.update', $shipment), ['status' => 'delivered'])
            ->assertSessionHasErrors('status');

        $this->assertSame('pending', $shipment->fresh()->status);

        $this->patch(route('courier.shipments.update', $shipment), ['status' => 'in_transit'])
            ->assertRedirect(route('courier.shipments.index'));

        $this->assertSame('in_transit', $shipment->fresh()->status);
        $this->assertSame('in_transit', $order->fresh()->status);
        $this->assertNotNull($shipment->fresh()->shipped_at);

        $this->patch(route('courier.shipments.update', $shipment), ['status' => 'delivered'])
            ->assertRedirect(route('courier.shipments.index'));

        $this->assertSame('delivered', $shipment->fresh()->status);
        $this->assertSame('delivered', $order->fresh()->status);
        $this->assertNotNull($shipment->fresh()->delivered_at);
    }

    public function test_cart_rejects_a_quantity_above_available_stock(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $seller = User::factory()->create(['role' => 'seller']);
        $product = Product::create([
            'seller_id' => $seller->id,
            'name' => 'Low Stock Item',
            'price' => 100,
            'stock_quantity' => 1,
            'status' => 'active',
        ]);

        $this->actingAs($customer)
            ->post(route('cart.items.store'), [
                'product_id' => $product->id,
                'quantity' => 2,
            ])
            ->assertSessionHasErrors('quantity');

        $this->assertDatabaseCount('cart_items', 0);
        $this->assertSame(1, $product->fresh()->stock_quantity);
    }

    public function test_checkout_validation_errors_are_shown_with_the_related_field(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $seller = User::factory()->create(['role' => 'seller']);
        $product = Product::create([
            'seller_id' => $seller->id,
            'name' => 'Checkout Test Item',
            'price' => 250,
            'stock_quantity' => 3,
            'status' => 'active',
        ]);

        $this->actingAs($customer)
            ->post(route('cart.items.store'), [
                'product_id' => $product->id,
                'quantity' => 1,
            ]);

        $this->from(route('checkout.create'))
            ->followingRedirects()
            ->post(route('checkout.store'), [
                'recipient_name' => '',
                'phone' => '09170000001',
                'address_line' => '123 Example Street',
                'barangay' => 'Lahug',
                'city' => 'Cebu City',
                'province' => 'Cebu',
            ])
            ->assertOk()
            ->assertSee('recipient-name-error', false)
            ->assertSee('aria-invalid="true"', false);
    }

    public function test_customer_cannot_access_management_pages(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);

        $this->actingAs($customer)
            ->get(route('manage.products.index'))
            ->assertForbidden();

        $this->get(route('manage.users.index'))
            ->assertForbidden();
    }

    public function test_demo_store_seeder_is_repeatable_and_creates_each_role_and_catalog_data(): void
    {
        $this->seed(DemoStoreSeeder::class);
        $this->seed(DemoStoreSeeder::class);

        $this->assertDatabaseCount('users', 5);
        $this->assertDatabaseCount('categories', 5);
        $this->assertDatabaseCount('products', 8);
        $this->assertSame('customer', User::query()->where('email', 'customer@example.com')->value('role'));
        $this->assertSame('seller', User::query()->where('email', 'seller@example.com')->value('role'));
        $this->assertSame('admin', User::query()->where('email', 'admin@example.com')->value('role'));
        $this->assertSame('courier', User::query()->where('email', 'courier@example.com')->value('role'));
        $this->assertTrue(Hash::check('password', User::query()->where('email', 'customer@example.com')->value('password')));
    }
}
