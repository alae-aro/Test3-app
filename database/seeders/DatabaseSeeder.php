<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\Product;
use App\Models\Review;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()
            ->count(3)
            ->create()
            ->each(function (User $user): void {
                Post::factory()
                    ->count(2)
                    ->for($user)
                    ->create()
                    ->each(function (Post $post) use ($user): void {
                        Comment::factory()->for($post)->for($user)->create();
                        Tag::factory()->for($post)->create();

                        $category = Category::factory()->for($post)->create();
                        $product = Product::factory()
                            ->for($user)
                            ->create(['created_by' => $user->id]);

                        $product->categories()->attach($category);

                        Review::factory()->for($product)->create();
                    });
            });
    }
}
