<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tree = [
            'Office supplies' => ['Writing & correction', 'Filing & archiving', 'Paper & stationery', 'Notebooks & planners', 'Office machines'],
            'Books & culture' => ['Novels & stories', 'University books', 'Dictionaries', 'Self-development', 'Religious books'],
            'School' => ['Textbooks', 'Bags & pencil cases', 'School notebooks', 'Geometry', 'Drawing & painting'],
            'Games & leisure' => ['Educational games', 'Creative kits', 'Gifts & party'],
            'Fine arts' => ['Acrylic & oil paint', 'Pencils & markers', 'Easels & canvases'],
        ];

        $position = 0;

        foreach ($tree as $parentName => $children) {
            $parent = Category::updateOrCreate(
                ['slug' => str($parentName)->slug()->toString()],
                ['name' => $parentName, 'parent_id' => null, 'sort_order' => $position++],
            );

            foreach (array_values($children) as $i => $childName) {
                Category::updateOrCreate(
                    ['slug' => str($childName)->slug()->toString()],
                    ['name' => $childName, 'parent_id' => $parent->id, 'sort_order' => $i],
                );
            }
        }
    }
}
