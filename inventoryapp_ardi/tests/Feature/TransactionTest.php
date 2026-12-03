<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TransactionTest extends TestCase
{
    use RefreshDatabase;

    private function createProduct(int $stock = 10): Product
    {
        $category = Category::create([
            'name'        => 'ATK',
            'description' => 'Alat tulis kantor.',
        ]);

        return Product::create([
            'name'        => 'Pulpen Gel Hitam',
            'category_id' => $category->id,
            'image'       => 'products/pen.png',
            'description' => 'Pulpen tinta gel 0.5mm.',
            'price'       => 5000,
            'stock'       => $stock,
        ]);
    }

    public function test_staff_can_create_stock_in_transaction_and_stock_increases(): void
    {
        $staff = User::factory()->staff()->create();
        $product = $this->createProduct(10);

        $response = $this->actingAs($staff)->post('/transaction', [
            'product_id' => $product->id,
            'type'       => 'in',
            'amount'     => 5,
            'notes'      => 'Restock mingguan.',
        ]);

        $response->assertRedirect('/transaction');
        $this->assertDatabaseHas('transactions', [
            'product_id' => $product->id,
            'user_id'    => $staff->id,
            'type'       => 'in',
            'amount'     => 5,
        ]);

        $product->refresh();
        $this->assertEquals(15, $product->stock);
    }

    public function test_staff_can_create_stock_out_transaction_and_stock_decreases(): void
    {
        $staff = User::factory()->staff()->create();
        $product = $this->createProduct(10);

        $response = $this->actingAs($staff)->post('/transaction', [
            'product_id'  => $product->id,
            'type'        => 'out',
            'amount'      => 4,
            'notes'       => 'Pengambilan divisi marketing.',
            'redirect_to' => 'product',
        ]);

        $response->assertRedirect("/product/{$product->id}");
        $product->refresh();
        $this->assertEquals(6, $product->stock);
    }

    public function test_stock_out_fails_when_amount_exceeds_available_stock(): void
    {
        $admin = User::factory()->admin()->create();
        $product = $this->createProduct(3);

        $response = $this->actingAs($admin)->from('/transaction/create')->post('/transaction', [
            'product_id' => $product->id,
            'type'       => 'out',
            'amount'     => 10,
            'notes'      => 'Terlalu banyak.',
        ]);

        $response->assertRedirect('/transaction/create');
        $response->assertSessionHasErrors('amount');
        $this->assertDatabaseCount('transactions', 0);
        $this->assertEquals(3, $product->fresh()->stock);
    }

    public function test_transaction_index_lists_and_filters_in_and_out_transactions(): void
    {
        $admin = User::factory()->admin()->create();
        $product = $this->createProduct(20);

        Transaction::create([
            'product_id' => $product->id,
            'user_id'    => $admin->id,
            'type'       => 'in',
            'amount'     => 8,
            'notes'      => 'Catatan Masuk Unik',
        ]);

        Transaction::create([
            'product_id' => $product->id,
            'user_id'    => $admin->id,
            'type'       => 'out',
            'amount'     => 2,
            'notes'      => 'Catatan Keluar Unik',
        ]);

        $this->actingAs($admin)->get('/transaction')
            ->assertStatus(200)
            ->assertSee('Catatan Masuk Unik')
            ->assertSee('Catatan Keluar Unik');

        $this->actingAs($admin)->get('/transaction?type=in')
            ->assertStatus(200)
            ->assertSee('Catatan Masuk Unik')
            ->assertDontSee('Catatan Keluar Unik');

        $this->actingAs($admin)->get('/transaction?type=out')
            ->assertStatus(200)
            ->assertSee('Catatan Keluar Unik')
            ->assertDontSee('Catatan Masuk Unik');
    }
}
