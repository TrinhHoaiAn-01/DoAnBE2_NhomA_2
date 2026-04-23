<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('home', [
            'categories' => $categories,
            'activeCategoryCount' => $categories->where('is_active', true)->count(),
        ]);
    }
}
