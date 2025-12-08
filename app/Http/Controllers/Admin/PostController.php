<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Category;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class PostController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Post::query()
            ->with(['category', 'tags', 'author'])
            ->latest('id');

        // Search
        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('excerpt', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $posts = $query->paginate(10)
            ->withQueryString()
            ->through(fn ($p) => [
                'id' => $p->id,
                'title' => $p->title,
                'excerpt' => $p->excerpt,
                'type' => $p->type ?? 'berita',
                'status' => $p->status,
                'category' => $p->category ? [
                    'id' => $p->category->id,
                    'name' => $p->category->name,
                ] : null,
                'tags' => $p->tags->map(fn($t) => [
                    'id' => $t->id,
                    'name' => $t->name,
                ]),
                'featured_image' => $p->featured_image,
                'published_at' => optional($p->published_at)->toDateTimeString(),
                'created_at' => optional($p->created_at)->toDateTimeString(),
            ]);

        $categories = Category::where('type', 'post')->orderBy('name')->get();

        return Inertia::render('Admin/Posts/Index', [
            'posts' => $posts,
            'categories' => $categories,
            'filters' => $request->only(['search', 'category', 'status', 'type']),
        ]);
    }

    public function create(): Response
    {
        $categories = Category::where('type', 'post')->orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return Inertia::render('Admin/Posts/Create', [
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:posts,slug'],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'type' => ['nullable', 'in:berita,artikel,pengumuman'],
            'status' => ['required', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'featured_image' => ['nullable', 'image', 'max:2048'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
            'seo_title' => ['nullable', 'string', 'max:60'],
            'seo_description' => ['nullable', 'string', 'max:160'],
            'seo_keywords' => ['nullable', 'string', 'max:255'],
        ]);

        // Generate slug if not provided
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);
        $data['type'] = $data['type'] ?? 'berita';
        $data['author_id'] = $request->user()->id;

        // Auto-set published_at when status is published
        if ($data['status'] === 'published' && empty($data['published_at'])) {
            $data['published_at'] = now();
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $path = $request->file('featured_image')->store('posts', 'public');
            $data['featured_image'] = $path;
        }

        // Store tags separately
        $tags = $data['tags'] ?? [];
        unset($data['tags']);

        $post = Post::create($data);

        // Attach tags
        if (!empty($tags)) {
            $post->tags()->attach($tags);
        }

        return redirect()->route('admin.posts.index')->with('success', 'Post berhasil dibuat');
    }

    public function edit(Post $post): Response
    {
        $post->load(['category', 'tags']);
        
        $categories = Category::where('type', 'post')->orderBy('name')->get();
        $tags = Tag::orderBy('name')->get();

        return Inertia::render('Admin/Posts/Edit', [
            'post' => [
                'id' => $post->id,
                'title' => $post->title,
                'slug' => $post->slug,
                'excerpt' => $post->excerpt,
                'content' => $post->content,
                'type' => $post->type,
                'status' => $post->status,
                'published_at' => $post->published_at?->format('Y-m-d\TH:i'),
                'category_id' => $post->category_id,
                'featured_image' => $post->featured_image,
                'tags' => $post->tags->pluck('id')->toArray(),
                'seo_title' => $post->seo_title,
                'seo_description' => $post->seo_description,
                'seo_keywords' => $post->seo_keywords,
            ],
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }

    public function update(Request $request, Post $post): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:posts,slug,' . $post->id],
            'excerpt' => ['nullable', 'string'],
            'content' => ['nullable', 'string'],
            'type' => ['nullable', 'in:berita,artikel,pengumuman'],
            'status' => ['required', 'in:draft,published,archived'],
            'published_at' => ['nullable', 'date'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'featured_image' => ['nullable', 'image', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
            'tags' => ['nullable', 'array'],
            'tags.*' => ['exists:tags,id'],
            'seo_title' => ['nullable', 'string', 'max:60'],
            'seo_description' => ['nullable', 'string', 'max:160'],
            'seo_keywords' => ['nullable', 'string', 'max:255'],
        ]);

        // Generate slug if not provided
        $data['slug'] = $data['slug'] ?? Str::slug($data['title']);

        // Auto-set published_at when status is changed to published
        if ($data['status'] === 'published' && empty($data['published_at']) && $post->status !== 'published') {
            $data['published_at'] = now();
        }

        // Handle featured image removal
        if ($request->boolean('remove_image') && $post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
            $data['featured_image'] = null;
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $path = $request->file('featured_image')->store('posts', 'public');
            $data['featured_image'] = $path;
        }

        // Store tags separately
        $tags = $data['tags'] ?? [];
        unset($data['tags']);
        unset($data['remove_image']);

        $post->update($data);

        // Sync tags
        $post->tags()->sync($tags);

        return redirect()->route('admin.posts.index')->with('success', 'Post berhasil diupdate');
    }

    public function destroy(Post $post): RedirectResponse
    {
        // Delete featured image
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();
        return back()->with('success', 'Post berhasil dihapus');
    }
}
