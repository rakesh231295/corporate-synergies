<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::with('blogCategory')->latest()->get();
        return view('admin.blogs.index', compact('blogs'));
    }

    public function create()
    {
        $categories = BlogCategory::active()->get();
        return view('admin.blogs.form', ['blog' => new Blog(), 'categories' => $categories]);
    }

    public function store(Request $request)
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug($data['title']);

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }
        $data['published_at'] = $data['published_at'] ?? now();

        $blog = Blog::create($data);

        if ($blog->blog_category_id) {
            $cat = BlogCategory::find($blog->blog_category_id);
            if ($cat) {
                $blog->category = $cat->name;
                $blog->save();
            }
        }

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post created successfully.');
    }

    public function edit(Blog $blog)
    {
        $categories = BlogCategory::active()->get();
        return view('admin.blogs.form', compact('blog', 'categories'));
    }

    public function update(Request $request, Blog $blog)
    {
        $data = $this->validateData($request);

        if ($request->hasFile('image')) {
            if ($blog->image) Storage::disk('public')->delete($blog->image);
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        if (!empty($data['blog_category_id'])) {
            $cat = BlogCategory::find($data['blog_category_id']);
            if ($cat) {
                $data['category'] = $cat->name;
            }
        }

        $blog->update($data);
        return redirect()->route('admin.blogs.index')->with('success', 'Blog post updated.');
    }

    public function destroy(Blog $blog)
    {
        if ($blog->image) Storage::disk('public')->delete($blog->image);
        $blog->delete();
        return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'title'            => 'required|string|max:255',
            'blog_category_id' => 'nullable|exists:blog_categories,id',
            'category'         => 'nullable|string|max:255',
            'tag'              => 'nullable|string|max:100',
            'excerpt'          => 'nullable|string|max:500',
            'content'          => 'required|string',
            'image'            => 'nullable|file|image|max:3072',
            'is_active'        => 'nullable|boolean',
            'is_featured'      => 'nullable|boolean',
            'published_at'     => 'nullable|date',
        ]);
    }
}
