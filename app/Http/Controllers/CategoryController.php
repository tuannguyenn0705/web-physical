<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Danh sách bài viết theo danh mục
     */
    public function show(Request $request, string $slug): View|RedirectResponse
    {
        if (isset(Category::LEGACY_SLUGS[$slug])) {
            return redirect()->route('categories.show', array_filter([
                'slug' => Category::LEGACY_SLUGS[$slug],
                'page' => $request->integer('page') > 1 ? $request->integer('page') : null,
            ]), 301);
        }

        $category = Category::where('slug', $slug)
            ->active()
            ->firstOrFail();

        $posts = $category->posts()
            ->published()
            ->with(['author', 'tags'])
            ->latest('published_at')
            ->paginate(15);

        $otherCategories = Category::active()
            ->root()
            ->whereKeyNot($category->id)
            ->whereHas('posts', fn ($query) => $query->published())
            ->orderBy('order')
            ->get();

        return view('categories.show', compact('category', 'posts', 'otherCategories'));
    }
}
