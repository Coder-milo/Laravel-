<?php

use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;

uses(Tests\TestCase::class, RefreshDatabase::class);

describe('Product Model', function () {
    it('has fillable attributes', function () {
        $fillable = (new Product)->getFillable();

        expect($fillable)->toContain('user_id')
            ->toContain('name')
            ->toContain('description')
            ->toContain('price')
            ->toContain('image_path');
    });

    it('belongs to a user', function () {
        $user = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id]);

        expect($product->user)->toBeInstanceOf(User::class)
            ->and($product->user->id)->toBe($user->id);
    });

    it('returns null image_url when image_path is null', function () {
        Storage::fake('public');
        $product = Product::factory()->create(['image_path' => null]);

        expect($product->image_url)->toBeNull();
    });

    it('returns image_url when image_path is set', function () {
        Storage::fake('public');
        $product = Product::factory()->create(['image_path' => 'products/test.jpg']);

        expect($product->image_url)->toBeString()
            ->toContain('products/test.jpg');
    });

    it('has a user relationship as HasMany from user side', function () {
        $user = User::factory()->create();
        $product = Product::factory()->create(['user_id' => $user->id]);

        expect($user->products)->toHaveCount(1)
            ->and($user->products->first()->id)->toBe($product->id);
    });
});
