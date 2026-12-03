<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use RefreshDatabase;

    private function createCategory(string $name = 'Elektronik'): Category
    {
        return Category::create([
            'name'        => $name,
            'description' => 'Deskripsi kategori '.$name,
        ]);
    }

    public function test_admin_can_create_product_with_image_upload(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $category = $this->createCategory('Elektronik');
        $image = UploadedFile::fake()->image('laptop.jpg', 300, 300);

        $response = $this->actingAs($admin)->post('/product', [
            'name'        => 'Laptop Asus ROG',
            'category_id' => $category->id,
            'image'       => $image,
            'description' => 'Laptop gaming performa tinggi.',
            'price'       => 20000000,
            'stock'       => 5,
        ]);

        $response->assertRedirect('/product');
        $response->assertSessionHas('success');

        $product = Product::first();
        $this->assertNotNull($product);
        $this->assertEquals('Laptop Asus ROG', $product->name);
        $this->assertEquals($category->id, $product->category_id);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_product_store_validates_image_upload(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $category = $this->createCategory();

        $response = $this->actingAs($admin)->from('/product/create')->post('/product', [
            'name'        => 'Produk Tanpa Gambar',
            'category_id' => $category->id,
            'description' => 'Deskripsi.',
            'price'       => 10000,
            'stock'       => 2,
        ]);

        $response->assertRedirect('/product/create');
        $response->assertSessionHasErrors(['image']);
        $this->assertDatabaseCount('products', 0);
    }

    public function test_admin_can_update_product_and_replace_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $category1 = $this->createCategory('Elektronik');
        $category2 = $this->createCategory('Aksesoris');

        $oldImagePath = UploadedFile::fake()->image('old.png')->store('products', 'public');
        $product = Product::create([
            'name'        => 'Produk Lama',
            'category_id' => $category1->id,
            'image'       => $oldImagePath,
            'description' => 'Deskripsi lama.',
            'price'       => 100000,
            'stock'       => 10,
        ]);

        $newImage = UploadedFile::fake()->image('new.png');

        $response = $this->actingAs($admin)->put("/product/{$product->id}", [
            'name'        => 'Produk Baru',
            'category_id' => $category2->id,
            'image'       => $newImage,
            'description' => 'Deskripsi baru.',
            'price'       => 150000,
            'stock'       => 20,
        ]);

        $response->assertRedirect('/product');
        $product->refresh();

        $this->assertEquals('Produk Baru', $product->name);
        $this->assertEquals($category2->id, $product->category_id);
        $this->assertEquals(150000, $product->price);
        $this->assertEquals(20, $product->stock);
        Storage::disk('public')->assertMissing($oldImagePath);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_admin_can_delete_product_and_its_image(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $category = $this->createCategory();
        $imagePath = UploadedFile::fake()->image('delete-me.jpg')->store('products', 'public');

        $product = Product::create([
            'name'        => 'Produk Dihapus',
            'category_id' => $category->id,
            'image'       => $imagePath,
            'description' => 'Akan dihapus.',
            'price'       => 50000,
            'stock'       => 3,
        ]);

        $response = $this->actingAs($admin)->delete("/product/{$product->id}");

        $response->assertRedirect('/product');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_product_index_and_show_display_category_name(): void
    {
        $staff = User::factory()->staff()->create();
        $category = $this->createCategory('Perlengkapan Kantor');
        $product = Product::create([
            'name'        => 'Printer Laser',
            'category_id' => $category->id,
            'image'       => 'products/printer.png',
            'description' => 'Printer laser monokrom.',
            'price'       => 2500000,
            'stock'       => 7,
        ]);

        $indexResponse = $this->actingAs($staff)->get('/product');
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Printer Laser');
        $indexResponse->assertSee('Perlengkapan Kantor');
        $indexResponse->assertSee('Transaksi');

        $showResponse = $this->actingAs($staff)->get("/product/{$product->id}");
        $showResponse->assertStatus(200);
        $showResponse->assertSee('Printer Laser');
        $showResponse->assertSee('Perlengkapan Kantor');
        $showResponse->assertSee('Catat Transaksi Produk Ini');
    }
}
