<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\View\View;

class PublicCategoryController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['events as published_events_count' => fn ($query) => $query->where('is_published', true)->where('starts_at', '>=', now())])
            ->orderBy('name')
            ->get();

        return view('public.categories.index', [
            'categories' => $categories,
        ]);
    }
}
