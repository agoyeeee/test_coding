<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductApiTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test Registration.
     */
    public function test_user_can_register()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Registration successful',
            ])
            ->assertJsonStructure([
                'success',
                'message',
                'data' => [
                    'user' => ['id', 'name', 'email', 'role'],
                    'token'
                ]
            ]);

        $this->assertDatabaseHas('users', ['email' => 'john@example.com']);
    }

    public function test_user_cannot_register_with_existing_email()
    {
        User::factory()->create(['email' => 'john@example.com']);

        $response = $this->postJson('/api/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'success' => false,
                'message' => 'Validation failed',
            ])
            ->assertJsonValidationErrors(['email']);
    }

    /**
     * Test Login.
     */
    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'john@example.com',
            'password' => 'password',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Login successful',
            ])
            ->assertJsonStructure([
                'data' => [
                    'user',
                    'token'
                ]
            ]);
    }

    public function test_user_cannot_login_with_invalid_credentials()
    {
        User::factory()->create(['email' => 'john@example.com', 'password' => bcrypt('password')]);

        $response = $this->postJson('/api/login', [
            'email' => 'john@example.com',
            'password' => 'wrongpassword',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'success' => false,
                'message' => 'Invalid credentials',
            ]);
    }

    /**
     * Test authenticated routes.
     */
    public function test_authenticated_user_can_get_profile()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->getJson('/api/me');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'email' => $user->email,
                ]
            ]);
    }

    public function test_authenticated_user_can_logout()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/logout');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Logout successful',
            ]);
    }

    /**
     * Test Product CRUD.
     */
    public function test_any_user_can_list_products()
    {
        Category::factory()->has(Product::factory()->count(3))->create();

        $response = $this->getJson('/api/products');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonCount(3, 'data');
    }

    public function test_any_user_can_get_product_detail()
    {
        $product = Product::factory()->create();

        $response = $this->getJson("/api/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $product->id,
                    'name' => $product->name,
                ]
            ]);
    }

    public function test_admin_can_create_product()
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();
        $file = UploadedFile::fake()->image('product.jpg');

        $response = $this->actingAs($admin, 'sanctum')->postJson('/api/products', [
            'name' => 'New Product',
            'description' => 'Product Description',
            'price' => 125.50,
            'category_id' => $category->id,
            'image' => $file,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Product created successfully',
            ]);

        $product = Product::first();
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_non_admin_cannot_create_product()
    {
        $user = User::factory()->create(['role' => 'user']);
        $category = Category::factory()->create();
        $file = UploadedFile::fake()->image('product.jpg');

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/products', [
            'name' => 'New Product',
            'description' => 'Product Description',
            'price' => 125.50,
            'category_id' => $category->id,
            'image' => $file,
        ]);

        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => 'This action is unauthorized.',
            ]);
    }

    public function test_admin_can_update_product()
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        $product = Product::factory()->create();
        $file = UploadedFile::fake()->image('updated.png');

        $response = $this->actingAs($admin, 'sanctum')->putJson("/api/products/{$product->id}", [
            'name' => 'Updated Product Name',
            'description' => 'Updated description',
            'price' => 200.00,
            'category_id' => $product->category_id,
            'image' => $file,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Product updated successfully',
                'data' => [
                    'name' => 'Updated Product Name',
                ]
            ]);

        $product->refresh();
        Storage::disk('public')->assertExists($product->image);
    }

    public function test_non_admin_cannot_update_product()
    {
        $user = User::factory()->create(['role' => 'user']);
        $product = Product::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->putJson("/api/products/{$product->id}", [
            'name' => 'Updated Product Name',
            'description' => 'Updated description',
            'price' => 200.00,
            'category_id' => $product->category_id,
        ]);

        $response->assertStatus(403);
    }

    public function test_admin_can_delete_product()
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => 'admin']);
        
        $file = UploadedFile::fake()->image('product.jpg');
        $path = $file->store('products', 'public');
        $product = Product::factory()->create(['image' => $path]);

        Storage::disk('public')->assertExists($path);

        $response = $this->actingAs($admin, 'sanctum')->deleteJson("/api/products/{$product->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'message' => 'Product deleted successfully',
            ]);

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        Storage::disk('public')->assertMissing($path);
    }

    /**
     * Test Filters, Search, and Sort.
     */
    public function test_products_can_be_filtered_by_category()
    {
        $category1 = Category::factory()->create(['name' => 'Electronics']);
        $category2 = Category::factory()->create(['name' => 'Books']);

        Product::factory()->create(['category_id' => $category1->id]);
        Product::factory()->create(['category_id' => $category2->id]);

        $response = $this->getJson('/api/products?category=' . $category1->id);
        $response->assertStatus(200)->assertJsonCount(1, 'data');

        $response2 = $this->getJson('/api/products?category=Books');
        $response2->assertStatus(200)->assertJsonCount(1, 'data');
    }

    public function test_products_can_be_filtered_by_price_range()
    {
        Product::factory()->create(['price' => 50]);
        Product::factory()->create(['price' => 150]);
        Product::factory()->create(['price' => 250]);

        $response = $this->getJson('/api/products?min_price=100&max_price=200');
        $response->assertStatus(200)->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['price' => "150.00"]);
    }

    public function test_products_can_be_searched_by_name()
    {
        Product::factory()->create(['name' => 'iPhone 15 Pro']);
        Product::factory()->create(['name' => 'Samsung Galaxy S24']);

        $response = $this->getJson('/api/products?search=iPhone');
        $response->assertStatus(200)->assertJsonCount(1, 'data');
        $response->assertJsonFragment(['name' => 'iPhone 15 Pro']);
    }

    public function test_products_can_be_sorted()
    {
        Product::factory()->create(['price' => 10, 'created_at' => now()->subDays(2)]);
        Product::factory()->create(['price' => 50, 'created_at' => now()->subDay()]);
        Product::factory()->create(['price' => 30, 'created_at' => now()]);

        // lowest price
        $response = $this->getJson('/api/products?sort=lowest_price');
        $data = $response->json('data');
        $this->assertEquals("10.00", $data[0]['price']);
        $this->assertEquals("30.00", $data[1]['price']);
        $this->assertEquals("50.00", $data[2]['price']);

        // highest price
        $response = $this->getJson('/api/products?sort=highest_price');
        $data = $response->json('data');
        $this->assertEquals("50.00", $data[0]['price']);

        // oldest
        $response = $this->getJson('/api/products?sort=oldest');
        $data = $response->json('data');
        $this->assertEquals("10.00", $data[0]['price']);
    }
}
