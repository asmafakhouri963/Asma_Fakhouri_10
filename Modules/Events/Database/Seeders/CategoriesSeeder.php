<?php

namespace Modules\Events\Database\Seeders;

use Illuminate\Database\Seeder;
use Modules\Events\Models\Category;

class CategoriesSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'workshop' => 'ورشة عمل',
            'meetup' => 'لقاء',
            'discussion' => 'جلسة نقاش',
            'volunteering' => 'حملة تطوعية',
        ] as $slug => $name) {
            Category::updateOrCreate(['slug' => $slug], ['name' => $name]);
        }
    }
}
