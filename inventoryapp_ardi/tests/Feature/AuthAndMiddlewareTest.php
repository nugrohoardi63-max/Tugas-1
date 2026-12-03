<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndMiddlewareTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_as_staff_and_be_logged_in(): void
    {
        $response = $this->post('/register', [
            'name'                  => 'Ardi Pratama',
            'email'                 => 'ardi@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $response->assertRedirect('/');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'ardi@example.com',
            'role'  => 'staff',
        ]);
    }

    public function test_user_can_login_and_logout(): void
    {
        $user = User::factory()->staff()->create([
            'email'    => 'staff@example.com',
            'password' => 'password123',
        ]);

        $loginResponse = $this->post('/login', [
            'email'    => 'staff@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertRedirect('/');
        $this->assertAuthenticatedAs($user);

        $logoutResponse = $this->post('/logout');
        $logoutResponse->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_login_fails_with_invalid_password(): void
    {
        User::factory()->staff()->create([
            'email'    => 'staff@example.com',
            'password' => 'password123',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email'    => 'staff@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_guest_is_redirected_to_login_on_protected_routes(): void
    {
        $this->get('/category')->assertRedirect('/login');
        $this->get('/product')->assertRedirect('/login');
        $this->get('/transaction')->assertRedirect('/login');
        $this->get('/profile')->assertRedirect('/login');
    }

    public function test_staff_cannot_access_admin_category_or_product_write_routes(): void
    {
        $staff = User::factory()->staff()->create();
        $category = Category::create([
            'name'        => 'Elektronik',
            'description' => 'Barang elektronik.',
        ]);
        $product = Product::create([
            'name'        => 'Tetikus Nirkabel',
            'image'       => 'products/mouse.png',
            'description' => 'Tetikus nirkabel ergonomis.',
            'price'       => 250000,
            'stock'       => 10,
            'category_id' => $category->id,
        ]);

        $this->actingAs($staff)->get('/category')->assertStatus(403);
        $this->actingAs($staff)->get('/category/create')->assertStatus(403);
        $this->actingAs($staff)->post('/category', ['name' => 'Uji', 'description' => 'Deskripsi'])->assertStatus(403);
        $this->actingAs($staff)->get("/category/{$category->id}")->assertStatus(403);
        $this->actingAs($staff)->get("/category/{$category->id}/edit")->assertStatus(403);
        $this->actingAs($staff)->put("/category/{$category->id}", ['name' => 'X', 'description' => 'Y'])->assertStatus(403);
        $this->actingAs($staff)->delete("/category/{$category->id}")->assertStatus(403);

        $this->actingAs($staff)->get('/product/create')->assertStatus(403);
        $this->actingAs($staff)->post('/product', [])->assertStatus(403);
        $this->actingAs($staff)->get("/product/{$product->id}/edit")->assertStatus(403);
        $this->actingAs($staff)->put("/product/{$product->id}", [])->assertStatus(403);
        $this->actingAs($staff)->delete("/product/{$product->id}")->assertStatus(403);

        $this->actingAs($staff)->get('/product')->assertStatus(200);
        $this->actingAs($staff)->get("/product/{$product->id}")->assertStatus(200);
        $this->actingAs($staff)->get('/transaction')->assertStatus(200);
        $this->actingAs($staff)->get('/transaction/create')->assertStatus(200);
        $this->actingAs($staff)->get('/profile')->assertStatus(200);
    }

    public function test_admin_can_access_all_routes(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::create([
            'name'        => 'Elektronik',
            'description' => 'Barang elektronik.',
        ]);
        $product = Product::create([
            'name'        => 'Papan Ketik Mekanis',
            'image'       => 'products/kb.png',
            'description' => 'Papan ketik mekanis nyaman.',
            'price'       => 800000,
            'stock'       => 15,
            'category_id' => $category->id,
        ]);

        $this->actingAs($admin)->get('/')->assertStatus(200);
        $this->actingAs($admin)->get('/category')->assertStatus(200);
        $this->actingAs($admin)->get('/category/create')->assertStatus(200);
        $this->actingAs($admin)->get("/category/{$category->id}")->assertStatus(200);
        $this->actingAs($admin)->get('/product')->assertStatus(200);
        $this->actingAs($admin)->get('/product/create')->assertStatus(200);
        $this->actingAs($admin)->get("/product/{$product->id}")->assertStatus(200);
        $this->actingAs($admin)->get("/product/{$product->id}/edit")->assertStatus(200);
        $this->actingAs($admin)->get('/transaction')->assertStatus(200);
        $this->actingAs($admin)->get('/transaction/create')->assertStatus(200);
        $this->actingAs($admin)->get('/profile')->assertStatus(200);
    }
}
