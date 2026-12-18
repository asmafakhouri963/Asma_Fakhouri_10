<?php

namespace Modules\Events\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Modules\Events\Models\Category;

/**
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    protected $model = Category::class;

    public function definition(): array
    {
        return [
            'name' => fake()->randomElement(['ورشة عمل', 'لقاء', 'جلسة نقاش', 'حملة تطوعية', 'معرض', 'محاضرة', 'رحلة تصوير']),
            'slug' => Str::lower(Str::random(10)),
        ];
    }
}
