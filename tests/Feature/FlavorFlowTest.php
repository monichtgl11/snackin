<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class FlavorFlowTest extends TestCase
{
    use DatabaseTransactions;

    public function test_flavor_required_and_saved_through_checkout(): void
    {
        $seller = User::create([
            'name' => 'Seller Uji', 'email' => 'seller-uji-' . uniqid() . '@example.test',
            'password' => 'password', 'role' => 'seller',
        ]);
        $store = Store::create([
            'user_id' => $seller->id, 'name' => 'Toko Uji', 'slug' => 'toko-uji-' . uniqid(),
            'status' => 'approved',
        ]);
        $category = Category::create(['name' => 'Cemilan Uji', 'slug' => 'cemilan-uji-' . uniqid()]);
        $product = Product::create([
            'store_id' => $store->id, 'category_id' => $category->id,
            'name' => 'Keripik Uji', 'slug' => 'keripik-uji-' . uniqid(),
            'price' => 10000, 'stock' => 20, 'is_active' => true,
            'flavors' => ['Coklat', 'Keju'],
        ]);
        $customer = User::create([
            'name' => 'Pembeli Uji', 'email' => 'pembeli-uji-' . uniqid() . '@example.test',
            'password' => 'password', 'role' => 'customer',
        ]);
        $customer->forceFill(['email_verified_at' => now()])->save();

        $this->actingAs($customer)
            ->post(route('cart.add', $product), ['qty' => 2])
            ->assertSessionHasErrors('flavor');

        $this->actingAs($customer)
            ->post(route('cart.add', $product), ['qty' => 2, 'flavor' => 'Durian'])
            ->assertSessionHasErrors('flavor');

        $this->actingAs($customer)
            ->post(route('cart.add', $product), ['qty' => 2, 'flavor' => 'Keju'])
            ->assertRedirect();

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id, 'variant' => 'Keju', 'qty' => 2,
        ]);

        $this->actingAs($customer)->get(route('product.show', $product))
            ->assertOk()->assertSee('Pilih rasa')->assertSee('Coklat')->assertSee('Keju');

        $this->actingAs($customer)->get(route('cart.index'))
            ->assertOk()->assertSee('Rasa:')->assertSee('Keju');

        $this->actingAs($customer)->post(route('checkout.store'), [
            'recipient' => 'Pembeli Uji', 'phone' => '08123456789',
            'address' => 'Jl. Uji No. 1', 'city' => 'Medan', 'postal_code' => '20111',
            'payment_method' => 'cod',
        ])->assertRedirect();

        $this->assertDatabaseHas('order_items', [
            'product_id' => $product->id, 'variant' => 'Keju', 'qty' => 2,
        ]);

        $order = \App\Models\Order::where('user_id', $customer->id)->firstOrFail();
        $this->actingAs($customer)->get(route('orders.show', $order))
            ->assertOk()->assertSee('Rasa:')->assertSee('Keju');
    }
}
