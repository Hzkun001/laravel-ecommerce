<?php

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->admin = User::create([
        'name' => 'Admin Test',
        'email' => 'admin_test@gmail.com',
        'password' => bcrypt('password'),
        'role' => 'admin',
    ]);

    $this->customer = User::create([
        'name' => 'Customer Test',
        'email' => 'customer_test@gmail.com',
        'password' => bcrypt('password'),
        'role' => 'customer',
    ]);

    $this->category = Category::create([
        'name' => 'Elektronik',
        'slug' => 'elektronik',
    ]);
});

test('guest cannot access product index', function () {
    $this->get(route('admin.products.index'))
        ->assertRedirect(route('login'));
});

test('customer cannot access product index', function () {
    $this->actingAs($this->customer)
        ->get(route('admin.products.index'))
        ->assertStatus(302);
});

test('admin can access product index', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.products.index'))
        ->assertStatus(200)
        ->assertSee('Daftar Produk');
});

test('admin can store product with image', function () {
    Storage::fake('public');

    $image = UploadedFile::fake()->image('laptop.jpg');

    $response = $this->actingAs($this->admin)
        ->post(route('admin.products.store'), [
            'category_id' => $this->category->id,
            'name' => 'Laptop Asus',
            'price' => 15000000,
            'stock' => 10,
            'description' => 'Laptop gaming asus rog.',
            'image' => $image,
        ]);

    $response->assertRedirect(route('admin.products.index'));

    $product = Product::first();
    expect($product)->not->toBeNull();
    expect($product->name)->toBe('Laptop Asus');
    expect($product->slug)->toBe('laptop-asus');
    expect($product->price)->toBe(15000000);
    expect($product->stock)->toBe(10);
    expect($product->description)->toBe('Laptop gaming asus rog.');
    expect($product->image)->not->toBeNull();

    Storage::disk('public')->assertExists($product->image);
});

test('admin can update product with new image', function () {
    Storage::fake('public');

    $product = Product::create([
        'category_id' => $this->category->id,
        'name' => 'Laptop Asus Old',
        'slug' => 'laptop-asus-old',
        'price' => 14000000,
        'stock' => 5,
        'description' => 'Deskripsi lama.',
        'image' => 'products/old_image.jpg',
    ]);

    Storage::disk('public')->put('products/old_image.jpg', 'content');

    $newImage = UploadedFile::fake()->image('laptop-new.jpg');

    $response = $this->actingAs($this->admin)
        ->put(route('admin.products.update', $product), [
            'category_id' => $this->category->id,
            'name' => 'Laptop Asus New',
            'price' => 16000000,
            'stock' => 8,
            'description' => 'Deskripsi baru.',
            'image' => $newImage,
        ]);

    $response->assertRedirect(route('admin.products.index'));

    $product->refresh();
    expect($product->name)->toBe('Laptop Asus New');
    expect($product->slug)->toBe('laptop-asus-new');
    expect($product->price)->toBe(16000000);
    expect($product->stock)->toBe(8);
    expect($product->description)->toBe('Deskripsi baru.');
    expect($product->image)->not->toBe('products/old_image.jpg');

    Storage::disk('public')->assertExists($product->image);
    Storage::disk('public')->assertMissing('products/old_image.jpg');
});

test('admin can delete product', function () {
    Storage::fake('public');

    $product = Product::create([
        'category_id' => $this->category->id,
        'name' => 'Laptop Asus To Delete',
        'slug' => 'laptop-asus-to-delete',
        'price' => 14000000,
        'stock' => 5,
        'description' => 'Deskripsi.',
        'image' => 'products/to_delete.jpg',
    ]);

    Storage::disk('public')->put('products/to_delete.jpg', 'content');

    $response = $this->actingAs($this->admin)
        ->delete(route('admin.products.destroy', $product));

    $response->assertRedirect(route('admin.products.index'));

    $this->assertDatabaseMissing('products', [
        'id' => $product->id,
    ]);

    Storage::disk('public')->assertMissing('products/to_delete.jpg');
});
