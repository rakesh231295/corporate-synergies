<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use App\Models\SiteSetting;

class BlogController extends Controller
{
    public function index()
    {
        $settings   = SiteSetting::getAllAsArray();
        $categories = BlogCategory::active()->withCount(['blogs' => fn($q) => $q->where('is_active', true)])->get();
        $featured   = Blog::featured()->latest('published_at')->first();
        $allBlogs   = Blog::with('blogCategory')->active()->get();

        $blogsByCategory = [];
        foreach ($categories as $cat) {
            $blogsByCategory[$cat->id] = [
                'category' => $cat,
                'blogs'    => $allBlogs->filter(fn($b) => $b->blog_category_id == $cat->id)->values(),
            ];
        }

        $uncategorised = $allBlogs->whereNull('blog_category_id')->values();

        return view('web.blog', compact('settings', 'featured', 'allBlogs', 'blogsByCategory', 'uncategorised', 'categories'));
    }

    public function show(string $slug)
    {
        $post     = Blog::with('blogCategory')->where('slug', $slug)->where('is_active', true)->firstOrFail();
        $settings = SiteSetting::getAllAsArray();

        $related = Blog::with('blogCategory')
            ->active()
            ->where('blog_category_id', $post->blog_category_id)
            ->where('id', '!=', $post->id)
            ->take(3)
            ->get();

        return view('web.blog-detail', compact('post', 'settings', 'related'));
    }
}
