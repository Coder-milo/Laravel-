<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    Storage::fake('public');
});

describe('Product Image Upload - Creación', function () {
    it('puede crear un producto con imagen', function () {
        $user = User::factory()->create();
        $image = UploadedFile::fake()->image('producto.jpg', 800, 600);

        $this->actingAs($user)
            ->post(route('products.store'), [
                'name' => 'Producto con Imagen',
                'price' => 50,
                'image' => $image,
            ])
            ->assertRedirect(route('products.index'));

        $product = Product::where('name', 'Producto con Imagen')->first();

        expect($product)->not->toBeNull()
            ->and($product->image_path)->not->toBeNull();

        Storage::disk('public')->assertExists($product->image_path);
    });

    it('puede crear un producto sin imagen', function () {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('products.store'), [
                'name' => 'Producto sin Imagen',
                'price' => 30,
            ])
            ->assertRedirect(route('products.index'));

        $product = Product::where('name', 'Producto sin Imagen')->first();

        expect($product)->not->toBeNull()
            ->and($product->image_path)->toBeNull();
    });

    it('rechaza archivos que no son imágenes', function () {
        $user = User::factory()->create();
        $file = UploadedFile::fake()->create('documento.pdf', 500, 'application/pdf');

        $this->actingAs($user)
            ->post(route('products.store'), [
                'name' => 'Producto',
                'price' => 10,
                'image' => $file,
            ])
            ->assertSessionHasErrors('image');
    });

    it('rechaza imágenes mayores a 2MB', function () {
        $user = User::factory()->create();
        $image = UploadedFile::fake()->image('grande.jpg')->size(3000); // 3MB

        $this->actingAs($user)
            ->post(route('products.store'), [
                'name' => 'Producto',
                'price' => 10,
                'image' => $image,
            ])
            ->assertSessionHasErrors('image');
    });
});

describe('Product Image Upload - Actualización', function () {
    it('reemplaza la imagen anterior al actualizar', function () {
        $user = User::factory()->create();
        $oldImage = UploadedFile::fake()->image('vieja.jpg');
        $oldPath = $oldImage->store('products', 'public');
        $product = Product::factory()->create([
            'user_id' => $user->id,
            'image_path' => $oldPath,
        ]);

        $newImage = UploadedFile::fake()->image('nueva.jpg');

        $this->actingAs($user)
            ->put(route('products.update', $product), [
                'name' => $product->name,
                'price' => $product->price,
                'image' => $newImage,
            ])
            ->assertRedirect(route('products.index'));

        $product->refresh();

        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($product->image_path);
        expect($product->image_path)->not->toBe($oldPath);
    });

    it('mantiene la imagen si no se sube una nueva al actualizar', function () {
        $user = User::factory()->create();
        $image = UploadedFile::fake()->image('imagen.jpg');
        $path = $image->store('products', 'public');
        $product = Product::factory()->create([
            'user_id' => $user->id,
            'image_path' => $path,
        ]);

        $this->actingAs($user)
            ->put(route('products.update', $product), [
                'name' => 'Nombre Actualizado',
                'price' => $product->price,
            ])
            ->assertRedirect(route('products.index'));

        $product->refresh();

        Storage::disk('public')->assertExists($path);
        expect($product->image_path)->toBe($path);
    });
});

describe('Product Image Upload - Eliminación', function () {
    it('elimina la imagen del storage al borrar el producto', function () {
        $user = User::factory()->create();
        $image = UploadedFile::fake()->image('a-borrar.jpg');
        $path = $image->store('products', 'public');
        $product = Product::factory()->create([
            'user_id' => $user->id,
            'image_path' => $path,
        ]);

        $this->actingAs($user)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        Storage::disk('public')->assertMissing($path);
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    });

    it('elimina el producto sin error aunque no tenga imagen', function () {
        $user = User::factory()->create();
        $product = Product::factory()->create([
            'user_id' => $user->id,
            'image_path' => null,
        ]);

        $this->actingAs($user)
            ->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    });
});
