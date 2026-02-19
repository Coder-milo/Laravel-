<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    config(['inertia.testing.ensure_pages_exist' => false]);
});

describe('Product CRUD - Autenticación', function () {
    it('redirige al login si no está autenticado', function () {
        $this->get(route('products.index'))->assertRedirect(route('login'));
        $this->post(route('products.store'))->assertRedirect(route('login'));
    });
});

describe('Product CRUD - Usuario Regular', function () {
    it('puede ver solo sus propios productos en el índice', function () {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $myProduct = Product::factory()->create(['user_id' => $user->id, 'name' => 'Mi Producto']);
        $otherProduct = Product::factory()->create(['user_id' => $other->id, 'name' => 'Producto Ajeno']);

        $response = $this->actingAs($user)->get(route('products.index'));

        $response->assertStatus(200)
            ->assertInertia(
                fn($page) => $page
                    ->component('Products/Index')
                    ->has('products', 1)
                    ->where('products.0.name', 'Mi Producto')
            );
    });

    it('puede crear un producto', function () {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('products.store'), [
            'name' => 'Producto Test',
            'description' => 'Descripción de prueba',
            'price' => 99.99,
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'user_id' => $user->id,
            'name' => 'Producto Test',
            'price' => 99.99,
        ]);
    });

    it('no puede editar un producto ajeno', function () {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $other->id]);

        $response = $this->actingAs($user)->put(route('products.update', $product), [
            'name' => 'Nombre Modificado',
            'price' => 10,
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('products', ['name' => 'Nombre Modificado']);
    });

    it('no puede eliminar un producto ajeno', function () {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $other->id]);

        $this->actingAs($user)
            ->delete(route('products.destroy', $product))
            ->assertForbidden();

        $this->assertDatabaseHas('products', ['id' => $product->id]);
    });

    it('puede editar su propio producto', function () {
        $user = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id, 'name' => 'Original']);

        $this->actingAs($user)
            ->put(route('products.update', $product), [
                'name' => 'Actualizado',
                'price' => 50,
            ])
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['id' => $product->id, 'name' => 'Actualizado']);
    });

    it('puede eliminar su propio producto', function () {
        $user = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    });
});

describe('Product CRUD - Admin', function () {
    it('puede ver todos los productos sin importar el dueño', function () {
        $admin = User::factory()->admin()->create();
        $user1 = User::factory()->create();
        $user2 = User::factory()->create();

        Product::factory()->create(['user_id' => $user1->id]);
        Product::factory()->create(['user_id' => $user2->id]);
        Product::factory()->create(['user_id' => $admin->id]);

        $response = $this->actingAs($admin)->get(route('products.index'));

        $response->assertStatus(200)
            ->assertInertia(
                fn($page) => $page
                    ->component('Products/Index')
                    ->has('products', 3)
            );
    });

    it('puede editar cualquier producto', function () {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id]);

        $this->actingAs($admin)
            ->put(route('products.update', $product), [
                'name' => 'Editado por Admin',
                'price' => 200,
            ])
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseHas('products', ['name' => 'Editado por Admin']);
    });

    it('puede eliminar cualquier producto', function () {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id]);

        $this->actingAs($admin)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    });
});

describe('Product Validación', function () {
    it('falla al crear sin nombre', function () {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('products.store'), ['price' => 10])
            ->assertSessionHasErrors('name');
    });

    it('falla al crear con precio negativo', function () {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('products.store'), ['name' => 'Test', 'price' => -5])
            ->assertSessionHasErrors('price');
    });
});
