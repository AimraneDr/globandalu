<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $rows = [];

        $featured = Product::query()->active()->featured()->latest()->take(8)->get();

        if ($featured->isNotEmpty()) {
            $rows[] = [
                'key' => 'featured',
                'title' => 'Featured products',
                'slug' => null,
                'products' => $featured->map($this->card(...))->all(),
            ];
        }

        foreach (array_slice(Category::tree(), 0, 4) as $category) {
            $ids = $this->idsOf($category);

            $products = Product::query()
                ->active()
                ->whereHas('categories', fn ($q) => $q->whereIn('categories.id', $ids))
                ->latest()
                ->take(8)
                ->get();

            if ($products->isEmpty()) {
                continue;
            }

            $rows[] = [
                'key' => 'category-'.$category['id'],
                'title' => $category['name'],
                'slug' => $category['slug'],
                'products' => $products->map($this->card(...))->all(),
            ];
        }

        return Inertia::render('Home', ['rows' => $rows]);
    }

    private function card(Product $product): array
    {
        return [
            'id' => $product->id,
            'name' => $product->name,
            'slug' => $product->slug,
            'price' => $product->price,
            'in_stock' => $product->stock_quantity > 0,
            'image_url' => $product->image_url,
        ];
    }

    /** The category's own id plus all its descendants' ids. */
    private function idsOf(array $node): array
    {
        $ids = [$node['id']];

        foreach ($node['children'] as $child) {
            $ids = [...$ids, ...$this->idsOf($child)];
        }

        return $ids;
    }
}
