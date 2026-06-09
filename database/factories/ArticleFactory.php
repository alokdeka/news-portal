<?php

namespace Database\Factories;

use App\Models\Article;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $tenantId = DB::table('tenants')->inRandomOrder()->value('id') ?? 1;
        
        // Grab a random author and category, or default to 1
        $authorId = DB::table('users')->where('tenant_id', $tenantId)->inRandomOrder()->value('id') ?? 1;
        $categoryId = DB::table('categories')->where('tenant_id', $tenantId)->inRandomOrder()->value('id') ?? 1;

        $title = $this->faker->realText(60);
        
        $images = [
            'https://images.unsplash.com/photo-1590283603385-17ffb3a7f29f?w=1200&q=80',
            'https://images.unsplash.com/photo-1588715830917-061036df31bd?w=1200&q=80',
            'https://images.unsplash.com/photo-1540747913346-19e32dc3e97e?w=1200&q=80',
            'https://images.unsplash.com/photo-1514306191717-452ec28c7814?w=1200&q=80',
            'https://images.unsplash.com/photo-1525598912003-663126343e1f?w=1200&q=80',
        ];

        return [
            'tenant_id'        => $tenantId,
            'author_id'        => $authorId,
            'category_id'      => $categoryId,
            'title'            => rtrim($title, '.'),
            'slug'             => Str::slug($title) . '-' . Str::random(5),
            'excerpt'          => $this->faker->paragraph(2),
            'body'             => '<p>' . implode('</p><p>', $this->faker->paragraphs(5)) . '</p>',
            'featured_image'   => $this->faker->randomElement($images),
            'status'           => $this->faker->randomElement(['published', 'published', 'draft']),
            'is_featured'      => $this->faker->boolean(20),
            'is_breaking'      => $this->faker->boolean(10),
            'view_count'       => $this->faker->numberBetween(100, 50000),
            'read_time'        => $this->faker->numberBetween(2, 10),
            'published_at'     => $this->faker->dateTimeBetween('-1 month', 'now'),
            'meta_title'       => rtrim($title, '.') . ' | India News Today',
            'meta_description' => $this->faker->sentence(),
            'created_at'       => $this->faker->dateTimeBetween('-2 months', '-1 month'),
            'updated_at'       => now(),
        ];
    }
}
