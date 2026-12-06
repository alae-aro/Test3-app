<?php

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Review;
use App\Models\Tag;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('model factories create records with their configured relationships', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();
    $comment = Comment::factory()->for($post)->for($user)->create();
    $tag = Tag::factory()->for($post)->create();
    $category = Category::factory()->for($post)->create();
    $product = Product::factory()->for($user)->create(['created_by' => $user->id]);
    $review = Review::factory()->for($product)->create();
    $product->categories()->attach($category);

    expect($post->user->is($user))->toBeTrue()
        ->and($user->posts->contains($post))->toBeTrue()
        ->and($user->comments->contains($comment))->toBeTrue()
        ->and($user->products->contains($product))->toBeTrue()
        ->and($user->createdProducts->contains($product))->toBeTrue()
        ->and($post->comments->contains($comment))->toBeTrue()
        ->and($post->tags->contains($tag))->toBeTrue()
        ->and($post->categories->contains($category))->toBeTrue()
        ->and($comment->user->is($user))->toBeTrue()
        ->and($comment->post->is($post))->toBeTrue()
        ->and($tag->post->is($post))->toBeTrue()
        ->and($category->post->is($post))->toBeTrue()
        ->and($product->user->is($user))->toBeTrue()
        ->and($product->creator->is($user))->toBeTrue()
        ->and($product->reviews->contains($review))->toBeTrue()
        ->and($review->product->is($product))->toBeTrue()
        ->and($product->categories->contains($category))->toBeTrue()
        ->and($category->products->contains($product))->toBeTrue();
});

test('database seeder creates linked sample records for each application table', function () {
    $this->seed(DatabaseSeeder::class);

    $this->assertDatabaseCount('users', 3);
    $this->assertDatabaseCount('posts', 6);
    $this->assertDatabaseCount('comments', 6);
    $this->assertDatabaseCount('tags', 6);
    $this->assertDatabaseCount('categories', 6);
    $this->assertDatabaseCount('products', 6);
    $this->assertDatabaseCount('reviews', 6);
    $this->assertDatabaseCount('category_product', 6);
});
