<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Attach to leaf categories only (the ones that have a parent).
        $leafIds = Category::whereNotNull('parent_id')->pluck('id');

        if ($leafIds->isEmpty()) {
            $this->command?->warn('No categories found. Run CategorySeeder first.');

            return;
        }

        Product::factory()
            ->count(60)
            ->create()
            ->each(fn(Product $product) => $product->categories()->attach(
                $leafIds->random(random_int(1, 3))->all()
            ));
    }
}
