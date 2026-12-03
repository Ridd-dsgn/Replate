<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrderFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function beforeRefreshingDatabase(): void
    {
        $db = (string) config('database.connections.'.config('database.default').'.database');

        if (str_contains(strtolower($db), 'replate')) {
            throw new \RuntimeException('Test dihentikan: memakai database asli ('.$db.').');
        }
    }

    private function makeUser(string $role, string $email): User
    {
        $user = new User();
        $user->forceFill([
            'name' => ucfirst($role).' '.$email,
            'email' => $email,
            'password' => bcrypt('password'),
            'role' => $role,
        ])->save();

        return $user;
    }

    private function makeProduct(User $merchant, int $stock = 5): Product
    {
        $category = Category::query()->first();

        if (! $category) {
            $category = new Category();
            $category->forceFill(['name' => 'Roti'])->save();
        }

        $product = new Product();
        $product->forceFill([
            'user_id' => $merchant->id,
            'category_id' => $category->id,
            'name' => 'Roti Uji',
            'description' => 'Produk untuk test',
            'normal_price' => 20000,
            'surplus_price' => 12000,
            'stock' => $stock,
            'pickup_deadline' => now()->addDay(),
            'status' => 'active',
        ])->save();

        return $product;
    }

    private function makeOrder(User $customer, Product $product, string $status, int $qty = 2): Order
    {
        $order = new Order();
        $order->forceFill([
            'user_id' => $customer->id,
            'total_price' => $product->surplus_price * $qty,
            'status' => $status,
        ])->save();

        $item = new OrderItem();
        $item->forceFill([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'quantity' => $qty,
            'price' => $product->surplus_price,
        ])->save();

        return $order;
    }

    public function test_pesan_mengurangi_stok_dan_membuat_order_pending(): void
    {
        $merchant = $this->makeUser('merchant', 'm1@test.local');
        $customer = $this->makeUser('customer', 'c1@test.local');
        $product = $this->makeProduct($merchant, 5);

        $this->actingAs($customer)
            ->post('/orders', ['product_id' => $product->id, 'quantity' => 2])
            ->assertRedirect();

        $this->assertSame(3, (int) $product->fresh()->stock);
        $this->assertDatabaseHas('orders', ['user_id' => $customer->id, 'status' => 'pending']);
        $this->assertDatabaseHas('order_items', ['product_id' => $product->id, 'quantity' => 2]);
    }

    public function test_pesan_melebihi_stok_ditolak_dan_stok_tetap(): void
    {
        $merchant = $this->makeUser('merchant', 'm1@test.local');
        $customer = $this->makeUser('customer', 'c1@test.local');
        $product = $this->makeProduct($merchant, 3);

        $this->actingAs($customer)
            ->post('/orders', ['product_id' => $product->id, 'quantity' => 4])
            ->assertSessionHasErrors('quantity');

        $this->assertSame(3, (int) $product->fresh()->stock);
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_cancel_dua_kali_stok_kembali_sekali(): void
    {
        $merchant = $this->makeUser('merchant', 'm1@test.local');
        $customer = $this->makeUser('customer', 'c1@test.local');
        $product = $this->makeProduct($merchant, 5);

        $this->actingAs($customer)->post('/orders', ['product_id' => $product->id, 'quantity' => 2]);
        $order = Order::query()->firstOrFail();
        $this->assertSame(3, (int) $product->fresh()->stock);

        $this->actingAs($merchant)
            ->patch("/merchant/orders/{$order->id}/status", ['status' => 'cancelled']);
        $this->assertSame(5, (int) $product->fresh()->stock);

        $this->actingAs($merchant)
            ->patch("/merchant/orders/{$order->id}/status", ['status' => 'cancelled'])
            ->assertSessionHasErrors('status');
        $this->assertSame(5, (int) $product->fresh()->stock);
    }

    public function test_customer_tidak_bisa_membuka_route_merchant(): void
    {
        $customer = $this->makeUser('customer', 'c1@test.local');

        $this->actingAs($customer)->get('/merchant/orders')->assertForbidden();
        $this->actingAs($customer)->get('/merchant/products')->assertForbidden();
        $this->actingAs($customer)->get('/merchant/dashboard')->assertForbidden();
    }

    public function test_merchant_lain_tidak_bisa_memproses_order(): void
    {
        $merchantA = $this->makeUser('merchant', 'ma@test.local');
        $merchantB = $this->makeUser('merchant', 'mb@test.local');
        $customer = $this->makeUser('customer', 'c1@test.local');
        $product = $this->makeProduct($merchantA, 5);
        $order = $this->makeOrder($customer, $product, 'pending');

        $this->actingAs($merchantB)
            ->patch("/merchant/orders/{$order->id}/status", ['status' => 'confirmed'])
            ->assertForbidden();

        $this->assertSame('pending', $order->fresh()->getRawOriginal('status'));
    }

    public function test_impact_hanya_menghitung_order_completed_milik_merchant(): void
    {
        $merchantA = $this->makeUser('merchant', 'ma@test.local');
        $merchantB = $this->makeUser('merchant', 'mb@test.local');
        $customer = $this->makeUser('customer', 'c1@test.local');
        $productA = $this->makeProduct($merchantA, 10);
        $productB = $this->makeProduct($merchantB, 10);

        $this->makeOrder($customer, $productA, 'completed', 3);
        $this->makeOrder($customer, $productA, 'pending', 4);
        $this->makeOrder($customer, $productA, 'cancelled', 5);
        $this->makeOrder($customer, $productB, 'completed', 7);

        $this->actingAs($merchantA)
            ->get('/merchant/dashboard')
            ->assertOk()
            ->assertViewHas('unitsSaved', 3)
            ->assertViewHas('completedOrders', 1);
    }
}