<?php

use App\Models\User;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;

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
});

test('guest cannot access category index', function () {
    $this->get(route('admin.categories.index'))
        ->assertRedirect(route('login'));
});

test('customer cannot access category index', function () {
    $this->actingAs($this->customer)
        ->get(route('admin.categories.index'))
        ->assertStatus(302); // Should redirect (back or elsewhere, due to AdminMiddleware)
});

test('admin can access category index', function () {
    $this->actingAs($this->admin)
        ->get(route('admin.categories.index'))
        ->assertStatus(200)
        ->assertSee('Daftar Kategori');
});

test('admin can store category', function () {
    $this->actingAs($this->admin)
        ->post(route('admin.categories.store'), [
            'name' => 'Elektronik',
        ])
        ->assertRedirect(route('admin.categories.index'));

    $this->assertDatabaseHas('categories', [
        'name' => 'Elektronik',
        'slug' => 'elektronik',
    ]);
});

test('admin cannot store duplicate category name', function () {
    Category::create(['name' => 'Buku', 'slug' => 'buku']);

    $response = $this->actingAs($this->admin)
        ->from(route('admin.categories.create'))
        ->post(route('admin.categories.store'), [
            'name' => 'Buku',
        ]);

    $response->assertRedirect(route('admin.categories.create'));
    $response->assertSessionHasErrors('name');
});

test('admin can update category', function () {
    $category = Category::create(['name' => 'Buku', 'slug' => 'buku']);

    $this->actingAs($this->admin)
        ->put(route('admin.categories.update', $category), [
            'name' => 'Buku Novel',
        ])
        ->assertRedirect(route('admin.categories.index'));

    $this->assertDatabaseHas('categories', [
        'id' => $category->id,
        'name' => 'Buku Novel',
        'slug' => 'buku-novel',
    ]);
});

test('admin can delete category', function () {
    $category = Category::create(['name' => 'Pakaian', 'slug' => 'pakaian']);

    $this->actingAs($this->admin)
        ->delete(route('admin.categories.destroy', $category))
        ->assertRedirect(route('admin.categories.index'));

    $this->assertDatabaseMissing('categories', [
        'id' => $category->id,
    ]);
});
