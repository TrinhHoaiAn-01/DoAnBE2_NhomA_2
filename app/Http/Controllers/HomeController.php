<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('home', [
            'categories' => $categories,
            'featuredProducts' => Product::query()
                ->with('category')
                ->where('is_active', true)
                ->latest()
                ->limit(8)
                ->get(),
        ]);
    }
}
