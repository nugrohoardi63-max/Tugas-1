<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RelationAndProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_and_update_profile(): void
    {
        $user = User::factory()->staff()->create();

        $this->actingAs($user)->get('/profile')
            ->assertStatus(200)
            ->assertSee('Buat Profil');

        $createResponse = $this->actingAs($user)->post('/profile', [
            'age' => 24,
            'bio' => 'Staf gudang operasional.',
        ]);

        $createResponse->assertRedirect('/profile');
        $this->assertDatabaseHas('profile', [
            'user_id' => $user->id,
            'age'     => 24,
            'bio'     => 'Staf gudang operasional.',
        ]);

        $user->refresh();
        $this->assertInstanceOf(Profile::class, $user->profile);
        $this->assertEquals($user->id, $user->profile->user->id);

        $updateResponse = $this->actingAs($user)->put('/profile', [
            'age' => 25,
            'bio' => 'Staf gudang senior.',
        ]);

        $updateResponse->assertRedirect('/profile');
        $this->assertDatabaseHas('profile', [
            'user_id' => $user->id,
            'age'     => 25,
            'bio'     => 'Staf gudang senior.',
        ]);
        $this->assertDatabaseCount('profile', 1);
    }

    public function test_category_detail_displays_related_products_list(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::create([
            'name'        => 'Elektronik',
            'description' => 'Kategori perangkat elektronik.',
        ]);

        $productA = Product::create([
            'name'        => 'Kamera Web HD',
            'category_id' => $category->id,
            'image'       => 'products/webcam.png',
            'description' => 'Kamera web 1080p.',
            'price'       => 500000,
            'stock'       => 6,
        ]);

        $productB = Product::create([
            'name'        => 'Headset Nirkabel',
            'category_id' => $category->id,
            'image'       => 'products/headset.png',
            'description' => 'Headset peredam bising.',
            'price'       => 750000,
            'stock'       => 9,
        ]);

        $response = $this->actingAs($admin)->get("/category/{$category->id}");

        $response->assertStatus(200);
        $response->assertSee('Daftar Produk dalam Kategori Elektronik');
        $response->assertSee($productA->name);
        $response->assertSee($productB->name);
        $this->assertCount(2, $category->products);
    }
}
