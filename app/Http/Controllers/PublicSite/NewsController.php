<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $query = Post::where('status', 'published')
            ->orderBy('published_at', 'desc');

        // Filter by type if specified
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('excerpt', 'like', "%{$search}%");
            });
        }

        $posts = $query->paginate(12)->withQueryString();

        return Inertia::render('Public/NewsIndex', [
            'posts' => $posts,
            'filters' => [
                'search' => $request->search,
                'type' => $request->type,
            ],
            'types' => [
                'news' => 'Berita',
                'article' => 'Artikel', 
                'announcement' => 'Pengumuman'
            ]
        ]);
    }

    public function show($slug)
    {
        $post = Post::where('slug', $slug)
            ->where('status', 'published')
            ->firstOrFail();

        // Get related posts
        $relatedPosts = Post::where('status', 'published')
            ->where('type', $post->type)
            ->where('id', '!=', $post->id)
            ->latest('published_at')
            ->limit(3)
            ->get(['id', 'title', 'slug', 'excerpt', 'published_at']);

        return Inertia::render('Public/NewsDetail', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
        ]);
    }
}