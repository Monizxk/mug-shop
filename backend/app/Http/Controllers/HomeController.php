<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    /**
     * Display the home page.
     */
    public function index()
    {
        $categories = Category::withCount('products')->get();
        $featuredProducts = Product::with('category')
            ->featured()
            ->orderBy('sales_count', 'desc')
            ->limit(8)
            ->get();

        return view('home', compact('categories', 'featuredProducts'));
    }
}
