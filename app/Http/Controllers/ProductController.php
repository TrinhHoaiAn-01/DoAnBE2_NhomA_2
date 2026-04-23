<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));
        $category = $request->string('category')->toString();
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('products.index', [
            'products' => Product::query()
                ->with('category')
                ->where('is_active', true)
                ->when($search !== '', function ($query) use ($search): void {
                    $query->where(function ($nested) use ($search): void {
                        $nested
                            ->where('name', 'like', "%{$search}%")
                            ->orWhere('brand', 'like', "%{$search}%");
                    });
                })
                ->when($category !== '', function ($query) use ($category): void {
                    $query->whereHas('category', function ($categoryQuery) use ($category): void {
                        $categoryQuery->where('slug', $category);
                    });
                })
                ->orderByDesc('created_at')
                ->get(),
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $category,
            'selectedCategoryModel' => $categories->firstWhere('slug', $category),
        ]);
    }

    public function show(Product $product): View
    {
        return view('products.show', [
            'product' => $product->load('category'),
            'relatedProducts' => Product::query()
                ->where('is_active', true)
                ->where('category_id', $product->category_id)
                ->whereKeyNot($product->id)
                ->limit(3)
                ->get(),
        ]);
    }
}
